<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ContentModerationService
{
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';
    public const NEEDS_REVIEW = 'needs_review';

    public function analyzeText(?string $text): array
    {
        $enabled = (bool) config('moderation.enabled', true);
        if (! $enabled) {
            return $this->result(self::APPROVED, [], []);
        }

        $text = (string) ($text ?? '');
        // Basic normalization: strip tags, lowercase, collapse spaces
        $normalized = Str::of(strip_tags($text))
            ->replaceMatches('/\s+/', ' ')
            ->lower()
            ->value();
        // Transliterate to ASCII (removes diacritics)
        $normalized = Str::ascii($normalized);
        // Leetspeak and symbol mapping to reduce evasion
        $leet = [ '0' => 'o','1' => 'i','3' => 'e','4' => 'a','5' => 's','7' => 't','$' => 's','@' => 'a','!' => 'i' ];
        $normalized = strtr($normalized, $leet);
        // Compress repeated letters (e.g., "sexxxy" -> "sexy")
        $normalized = preg_replace('/([a-z])\1+/i', '$1', $normalized);

        // Additional hardening against bypasses:
        // 1) Remove zero-width/invisible separators and NBSP
        $noInvisible = preg_replace('/[\x{200B}\x{200C}\x{200D}\x{2060}\x{00A0}]/u', '', (string) $normalized);
        // 2) Build a compact form by collapsing limited separators between letters (handles s e x y, s🧯e🧯x🧯y)
        $compact = $noInvisible;
        if ($compact !== null) {
            // Iteratively remove up to two separators between letters; repeat a few times to catch chains
            $prev = null; $iter = 0;
            while ($prev !== $compact && $iter < 3) {
                $prev = $compact;
                // Remove 1-2 separator chars between ASCII letters
                $compact = preg_replace('/([a-z])(?:[\s\p{Z}\p{P}\p{S}\x{200B}\x{200C}\x{200D}\x{2060}\x{00A0}]{1,2})(?=[a-z])/iu', '$1', (string) $compact);
                $iter++;
            }
            // Also compress repeated letters again after compaction
            $compact = preg_replace('/([a-z])\1+/i', '$1', (string) $compact);
        }
        $normalizedForMatch = (string) ($noInvisible ?? $normalized);
        $compactForMatch = (string) ($compact ?? $normalizedForMatch);

        $filters = (array) config('moderation.filters', []);
        $scores = [];
        $reasons = [];

        foreach ($filters as $category => $cfg) {
            $hardWords = collect((array) ($cfg['words'] ?? []))
                ->filter(fn($w) => is_string($w) && trim($w) !== '')
                ->values();
            $softWords = collect((array) ($cfg['soft_words'] ?? []))
                ->filter(fn($w) => is_string($w) && trim($w) !== '')
                ->values();
            $hardPatterns = collect((array) ($cfg['patterns'] ?? []))
                ->filter(fn($p) => is_string($p) && trim($p) !== '')
                ->values();
            $softPatterns = collect((array) ($cfg['soft_patterns'] ?? []))
                ->filter(fn($p) => is_string($p) && trim($p) !== '')
                ->values();

            // Helper to match against both normalized forms
            $matchesBoth = function (string $regex) use ($normalizedForMatch, $compactForMatch): bool {
                // Suppress invalid regex errors defensively
                if (@preg_match($regex, '') === false) return false;
                return (bool) (preg_match($regex, $normalizedForMatch) || preg_match($regex, $compactForMatch));
            };

            // Hard block terms (score 1.0)
            foreach ($hardWords as $w) {
                $pattern = '/(?<![\w])' . preg_quote(mb_strtolower($w), '/') . '(?![\w])/u';
                if ($w !== '' && $matchesBoth($pattern)) {
                    $scores[$category] = max($scores[$category] ?? 0, 1.0);
                    $reasons[] = $category . ':"' . $w . '"';
                }
            }

            // Soft indicators (score = review threshold)
            if (!$softWords->isEmpty()) {
                $reviewScore = (float) config('moderation.thresholds.review', 0.5);
                foreach ($softWords as $w) {
                    $pattern = '/(?<![\w])' . preg_quote(mb_strtolower($w), '/') . '(?![\w])/u';
                    if ($w !== '' && $matchesBoth($pattern)) {
                        $scores[$category] = max($scores[$category] ?? 0, $reviewScore);
                        $reasons[] = $category . ' (soft):"' . $w . '"';
                    }
                }
            }

            // Hard regex patterns (score 1.0)
            foreach ($hardPatterns as $p) {
                $pattern = '/' . trim($p, '/') . '/i';
                if ($matchesBoth($pattern)) {
                    $scores[$category] = max($scores[$category] ?? 0, 1.0);
                    $reasons[] = $category . ' (pattern):"' . $p . '"';
                }
            }

            // Soft regex patterns (score = review threshold)
            if (!$softPatterns->isEmpty()) {
                $reviewScore = (float) config('moderation.thresholds.review', 0.5);
                foreach ($softPatterns as $p) {
                    $pattern = '/' . trim($p, '/') . '/i';
                    if ($matchesBoth($pattern)) {
                        $scores[$category] = max($scores[$category] ?? 0, $reviewScore);
                        $reasons[] = $category . ' (soft pattern):"' . $p . '"';
                    }
                }
            }
        }

        // Aggregate rule-based
        $maxRule = empty($scores) ? 0.0 : max($scores);
        $block = (float) config('moderation.thresholds.block', 0.9);
        $review = (float) config('moderation.thresholds.review', 0.5);
        $ruleDecision = self::APPROVED;
        if ($maxRule >= $block) {
            $ruleDecision = self::REJECTED;
        } elseif ($maxRule >= $review) {
            $ruleDecision = self::NEEDS_REVIEW;
        }

        // Optional semantic layer
        $semanticEnabled = (bool) data_get(config('moderation.semantic'), 'enabled', false);
        if (! $semanticEnabled) {
            return $this->result($ruleDecision, $reasons, $scores);
        }

        // Call local semantic API with short timeout
        $endpoint = (string) data_get(config('moderation.semantic'), 'endpoint', '');
        $toMs = (int) data_get(config('moderation.semantic'), 'timeout_ms', 900);
        $semReject = (float) data_get(config('moderation.semantic.thresholds'), 'reject', 0.85);
        $semReview = (float) data_get(config('moderation.semantic.thresholds'), 'review', 0.6);

        $semDecision = null;
        try {
            if ($endpoint) {
                $payload = json_encode(['text' => $normalizedForMatch]);
                $secret = (string) data_get(config('moderation.semantic'), 'secret', '');
                $headers = "Content-Type: application/json\r\nAccept: application/json\r\n";
                if (!empty($secret)) { $headers .= 'X-Internal-Secret: ' . $secret . "\r\n"; }
                $opts = [
                    'http' => [
                        'method' => 'POST',
                        'header' => $headers,
                        'content' => $payload,
                        'timeout' => max(1, (int) ceil($toMs / 1000)),
                    ]
                ];
                $ctx = stream_context_create($opts);
                $resp = @file_get_contents($endpoint, false, $ctx);
                if ($resp !== false) {
                    $json = json_decode($resp, true);
                    if (is_array($json)) {
                        $semScores = (array) data_get($json, 'scores', []);
                        $semReasons = (array) data_get($json, 'reasons', []);
                        // max score across categories
                        $maxSem = 0.0;
                        foreach ($semScores as $v) { $maxSem = max($maxSem, (float) $v); }
                        if ($maxSem >= $semReject) { $semDecision = self::REJECTED; }
                        elseif ($maxSem >= $semReview) { $semDecision = self::NEEDS_REVIEW; }
                        else { $semDecision = self::APPROVED; }
                        // Merge reasons/scores (keep separate source labels prefixed)
                        foreach ($semScores as $k => $v) { $scores['sem_'.$k] = (float) $v; }
                        foreach ($semReasons as $r) { $reasons[] = 'sem:'.$r; }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Ignore semantic failures; fall back to rules
            $semDecision = null;
        }

        // Merge decisions conservatively: any reject wins; review upgrades if rule was approved
        if ($semDecision === self::REJECTED || $ruleDecision === self::REJECTED) {
            return $this->result(self::REJECTED, array_values(array_unique($reasons)), $scores);
        }
        if ($semDecision === self::NEEDS_REVIEW || $ruleDecision === self::NEEDS_REVIEW) {
            return $this->result(self::NEEDS_REVIEW, array_values(array_unique($reasons)), $scores);
        }
        return $this->result(self::APPROVED, array_values(array_unique($reasons)), $scores);
    }

    public function analyzeImage(?UploadedFile $file): array
    {
        $enabled = (bool) config('moderation.enabled', true);
        if (! $enabled || ! $file) {
            return $this->result(self::APPROVED, [], []);
        }

        // MIME & size enforced already by validation; re-check conservatively
        $allowed = (array) config('moderation.media.allowed_mimes');
        $maxSizeMb = (int) config('moderation.media.max_size_mb', 5);
        $bytes = $file->getSize();
        if (! in_array($file->getMimeType(), $allowed, true)) {
            return $this->result(self::REJECTED, ['mime_not_allowed'], ['mime' => 1.0]);
        }
        if ($bytes && ($bytes > ($maxSizeMb * 1024 * 1024))) {
            return $this->result(self::REJECTED, ['too_large'], ['size' => 1.0]);
        }

        // Optional simple heuristic (disabled by default)
        if (config('moderation.media.basic_nsfw_heuristics')) {
            // Extremely naive: high skin-tone pixel ratio placeholder (NOT used by default)
            // We won't implement heavy processing to keep it free and lightweight
        }

        $decision = self::APPROVED;
        $reasons = [];
        $scores = [];

        // At this point, mime/size approved; keep APPROVED unless semantic flags something
        // Optional simple heuristic (disabled by default)
        if (config('moderation.media.basic_nsfw_heuristics')) {
            // Placeholder for any future light heuristic
        }

        // Optional semantic image layer
        $semImgEnabled = (bool) data_get(config('moderation.semantic_image'), 'enabled', false);
        if ($semImgEnabled) {
            $endpoint = (string) data_get(config('moderation.semantic_image'), 'endpoint', '');
            $toMs = (int) data_get(config('moderation.semantic_image'), 'timeout_ms', 900);
            $semReject = (float) data_get(config('moderation.semantic_image.thresholds'), 'reject', 0.85);
            $semReview = (float) data_get(config('moderation.semantic_image.thresholds'), 'review', 0.65);
            try {
                if ($endpoint) {
                    $contents = file_get_contents($file->getRealPath());
                    $b64 = base64_encode($contents ?: '');
                    $payload = json_encode(['image_base64' => $b64, 'mime' => $file->getMimeType()]);
                    $secret = (string) data_get(config('moderation.semantic_image'), 'secret', '');
                    $headers = "Content-Type: application/json\r\nAccept: application/json\r\n";
                    if (!empty($secret)) { $headers .= 'X-Internal-Secret: ' . $secret . "\r\n"; }
                    $opts = [
                        'http' => [
                            'method' => 'POST',
                            'header' => $headers,
                            'content' => $payload,
                            'timeout' => max(1, (int) ceil($toMs / 1000)),
                        ]
                    ];
                    $ctx = stream_context_create($opts);
                    $resp = @file_get_contents($endpoint, false, $ctx);
                    if ($resp !== false) {
                        $json = json_decode($resp, true);
                        if (is_array($json)) {
                            $semScores = (array) data_get($json, 'scores', []);
                            $semReasons = (array) data_get($json, 'reasons', []);
                            $maxSem = 0.0;
                            foreach ($semScores as $v) { $maxSem = max($maxSem, (float) $v); }
                            if ($maxSem >= $semReject) { $decision = self::REJECTED; }
                            elseif ($maxSem >= $semReview) { $decision = self::NEEDS_REVIEW; }
                            foreach ($semScores as $k => $v) { $scores['sem_img_'.$k] = (float) $v; }
                            foreach ($semReasons as $r) { $reasons[] = 'sem_img:'.$r; }
                        }
                    }
                }
            } catch (\Throwable $e) {
                // ignore failures, keep default APPROVED
            }
        }

        return $this->result($decision, $reasons, $scores);
    }

    private function result(string $decision, array $reasons, array $scores): array
    {
        return [
            'decision' => $decision,
            'reasons' => array_values(array_unique($reasons)),
            'scores' => $scores,
        ];
    }
}
