<?php
// php tools/chat_contacts_for.php 3
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Follow;
use App\Models\User;
use App\Models\Message;

$id = $argv[1] ?? 3;
$followingIds = Follow::where('follower_id', $id)->where('status', 'accepted')->pluck('following_id')->toArray();

$users = User::whereIn('id', $followingIds)->where('banned', false)->get(['id','name','profile_picture']);

foreach($users as $u){
    $last = Message::conversation($id, $u->id)->latest('created_at')->first();
    $unread = Message::where('sender_id', $u->id)->where('receiver_id', $id)->where('is_read', false)->count();
    echo json_encode(['id'=>$u->id,'name'=>$u->name,'last'=> $last? $last->message: null, 'unread'=>$unread], JSON_UNESCAPED_SLASHES) . "\n";
}

if(empty($followingIds)) echo "No accepted follows for user {$id}\n";
