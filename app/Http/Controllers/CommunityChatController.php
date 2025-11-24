<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityMember;
use App\Models\CommunityMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommunityChatController extends Controller
{
    protected function ensureMember(Community $community)
    {
        if (!Auth::check()) {
            return [false, response()->json(['message' => 'Unauthenticated'], 401)];
        }
        $isMember = CommunityMember::where('community_id', $community->id)
            ->where('user_id', Auth::id())
            ->where('status', 'approved')
            ->exists();
        if (!$isMember) {
            return [false, response()->json(['message' => 'You are not a member of this community'], 403)];
        }
        return [true, null];
    }

    public function messages(Community $community)
    {
        [$ok, $resp] = $this->ensureMember($community);
        if(!$ok) return $resp;
        $messages = CommunityMessage::with(['sender:id,name,profile_picture'])
            ->where('community_id', $community->id)
            ->orderBy('created_at', 'asc')
            ->limit(200)
            ->get()
            ->map(function($m){
                return [
                    'id' => $m->id,
                    'text' => $m->message,
                    'sender_id' => $m->sender_id,
                    'sender_name' => optional($m->sender)->name,
                    'sender_photo' => optional($m->sender)->profile_picture_url ?? asset('images/avatar5.png'),
                    'created_at' => $m->created_at,
                ];
            });
        return response()->json(['data' => $messages]);
    }

    public function store(Request $request, Community $community)
    {
        [$ok, $resp] = $this->ensureMember($community);
        if(!$ok) return $resp;
        $data = $request->validate([
            'message' => ['required','string','max:2000']
        ]);
        $msg = CommunityMessage::create([
            'community_id' => $community->id,
            'sender_id' => Auth::id(),
            'message' => $data['message'],
        ]);
        return response()->json(['data' => [
            'id' => $msg->id,
            'text' => $msg->message,
            'sender_id' => $msg->sender_id,
            'created_at' => $msg->created_at,
        ]], 201);
    }
}
