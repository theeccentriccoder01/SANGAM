<?php
// Usage: php tools/suggestions_for.php REGISTRATION_NUMBER
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Follow;

$reg = $argv[1] ?? null;
if (! $reg) { echo "Usage: php tools/suggestions_for.php REGISTRATION_NUMBER\n"; exit(1); }

$user = User::where('registration_number', $reg)->first();
if (! $user) { echo "User {$reg} not found\n"; exit(1); }

echo "As user id={$user->id} name={$user->name} (reg={$user->registration_number})\n";

$followingIds = Follow::where('follower_id', $user->id)->where('status', 'accepted')->pluck('following_id')->toArray();
$exclude = array_merge($followingIds, [$user->id]);

$suggestions = User::whereNotIn('id', $exclude)->where('banned', false)->limit(50)->get(['id','name','registration_number']);

echo "Excluded ids: " . json_encode($exclude) . "\n";
echo "Suggestions count: " . $suggestions->count() . "\n";
foreach($suggestions as $s) { echo "{$s->id} - {$s->name} ({$s->registration_number})\n"; }

// Also show any follow rows between this user and ALM12345 if exists
$alm = User::where('registration_number', 'ALM12345')->first();
if($alm){
    $f1 = Follow::where('follower_id', $user->id)->where('following_id', $alm->id)->first();
    $f2 = Follow::where('follower_id', $alm->id)->where('following_id', $user->id)->first();
    echo "\nFollow {$user->id} -> {$alm->id}: " . ($f1 ? json_encode($f1->toArray()) : 'NONE') . "\n";
    echo "Follow {$alm->id} -> {$user->id}: " . ($f2 ? json_encode($f2->toArray()) : 'NONE') . "\n";
}

echo "Done.\n";
