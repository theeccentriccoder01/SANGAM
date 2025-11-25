<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminCommunityController extends Controller
{
    public function index()
    {
        if (!Auth::check() || !Auth::user()->is_admin) abort(403);
        $pending = Community::pending()->orderBy('created_at','desc')->get();
        $approved = Community::approved()->orderBy('name')->get();
        return view('admin.communities.index', compact('pending','approved'));
    }

    public function approve(Community $community)
    {
        if (!Auth::check() || !Auth::user()->is_admin) abort(403);
        $community->status = 'approved';
        $community->approved_by = Auth::id();
        $community->approved_at = now();
        $community->save();
        // Approve owner membership
        CommunityMember::where('community_id',$community->id)
            ->where('role','owner')
            ->update(['status'=>'approved']);
        return back()->with('success','Community approved');
    }

    public function reject(Community $community)
    {
        if (!Auth::check() || !Auth::user()->is_admin) abort(403);
        $community->status = 'rejected';
        $community->approved_by = Auth::id();
        $community->approved_at = now();
        $community->save();
        return back()->with('success','Community rejected');
    }
}
