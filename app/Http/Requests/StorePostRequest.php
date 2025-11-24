<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:300',
            'content' => 'nullable|string|max:1000',
            'media' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp,svg|max:5120', // 5MB
            'visibility' => 'in:public,friends,private',
        ];
    }

    /**
     * Get custom validation rules after loading.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $hasTitle = trim((string) $this->input('title', '')) !== '';
            $hasText = trim((string) $this->input('content', '')) !== '';
            $hasMedia = $this->hasFile('media');
            if (! $hasTitle && ! $hasText && ! $hasMedia) {
                $validator->errors()->add('content', 'Please add a title, write something, or add an image.');
            }
        });
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'content.max' => 'Post content cannot exceed 1000 characters.',
            'media.image' => 'Please upload a valid image file.',
            'media.mimes' => 'Supported image types: jpeg, jpg, png, gif, webp, svg.',
            'media.max' => 'Image size must be 5MB or less.',
            'visibility.in' => 'Invalid visibility setting.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Normalize title
        $title = (string) $this->input('title', '');
        if (is_string($title)) {
            $title = preg_replace('/<script[^>]*>.*?<\\/script>/is', '', $title);
            $title = strip_tags($title);
            $title = trim($title);
        } else {
            $title = '';
        }

        // Normalize and sanitize content input, preserving only plain text
        $content = (string) $this->input('content', '');

        // If content is empty, or looks like a URL-encoded query string (e.g. "_token=...&content=hi"),
        // try to extract the actual content from either the provided field or the raw body.
        $looksLikeQuery = is_string($content) && $content !== '' && preg_match('/(^|&)content=|(^|&)_token=|=.+&/i', $content);
        if ($content === '' || $looksLikeQuery) {
            // Attempt to parse from the field itself if it contains a query string
            if ($looksLikeQuery) {
                $parsed = [];
                parse_str($content, $parsed);
                if (isset($parsed['content']) && is_string($parsed['content'])) {
                    $content = (string) $parsed['content'];
                }
            }
            // If still empty, inspect raw body (covers cases where server hands raw urlencoded body)
            if ($content === '') {
                try {
                    $raw = (string) $this->getContent();
                    if (is_string($raw) && $raw !== '' && strpos($raw, 'content=') !== false) {
                        $parsedRaw = [];
                        parse_str($raw, $parsedRaw);
                        if (isset($parsedRaw['content']) && is_string($parsedRaw['content'])) {
                            $content = (string) $parsedRaw['content'];
                        }
                    }
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        }

        // Sanitize content: remove scripts/styles, allow a safe subset of tags
        if (is_string($content)) {
            // Remove script/style blocks entirely
            $content = preg_replace('/<\s*script[^>]*>.*?<\s*\/\s*script\s*>/is', '', $content);
            $content = preg_replace('/<\s*style[^>]*>.*?<\s*\/\s*style\s*>/is', '', $content);
            // Allow basic formatting tags only
            $allowed = '<b><strong><i><em><u><s><ul><ol><li><p><br><blockquote><code><pre>';
            $content = strip_tags($content, $allowed);
            // Trim whitespace
            $content = trim($content);
        } else {
            $content = '';
        }

        $this->merge([
            'title' => $title,
            'content' => $content,
        ]);

        // Set default visibility
        if (! $this->has('visibility')) {
            $this->merge([
                'visibility' => 'public',
            ]);
        }
    }
}
