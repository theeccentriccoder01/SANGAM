<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityMember;
use App\Models\CommunityMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class CommunityController extends Controller
{
    public function index()
    {
        $communities = Community::approved()->withCount('approvedMembers')->orderBy('name')->paginate(12);
        return view('communities.index', compact('communities'));
    }

    public function show($slug)
    {
        $community = Community::where('slug', $slug)->firstOrFail();
        if ($community->status !== 'approved' && !(Auth::check() && Auth::user()->is_admin)) {
            abort(404);
        }
        $memberCount = $community->approvedMembers()->count();
        $isMember = false;
        if (Auth::check()) {
            $isMember = CommunityMember::where('community_id', $community->id)
                ->where('user_id', Auth::id())
                ->where('status','approved')
                ->exists();
        }
        return view('communities.show', compact('community','memberCount','isMember'));
    }

    public function create()
    {
        if (!Auth::check()) return redirect()->route('login');
        return view('communities.create');
    }

    public function store(Request $request)
    {
        if (!Auth::check()) return redirect()->route('login');
        $data = $request->validate([
            'name' => ['required','string','max:120','unique:communities,name'],
            'description' => ['nullable','string','max:800'],
            'cover_image' => ['nullable','url','max:255'],
            'cover_image_file' => ['nullable','image','mimes:jpg,jpeg,png,webp,gif','max:2048'],
        ]);
        $slug = Str::slug($data['name']);
        // ensure unique slug
        $base = $slug; $i = 2; while(Community::where('slug',$slug)->exists()){ $slug = $base.'-'.$i; $i++; }
        $cover = $data['cover_image'] ?? null;
            if ($request->hasFile('cover_image_file')) {
                // Store on public disk so files are available under /storage
                $path = $request->file('cover_image_file')->store('communities/covers', 'public');
                // Build public URL using the /storage symlink convention
                $cover = asset('storage/'.$path);
            }
        $community = Community::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'cover_image' => $cover,
            'created_by' => Auth::id(),
            'status' => 'pending',
        ]);
        // auto add creator as owner member but pending until approval
        CommunityMember::create([
            'community_id' => $community->id,
            'user_id' => Auth::id(),
            'role' => 'owner',
            'status' => 'pending',
        ]);
        return redirect()->route('communities.index')->with('success','Community submitted for approval.');
    }

    public function join($slug)
    {
        if (!Auth::check()) return redirect()->route('login');
        $community = Community::where('slug',$slug)->firstOrFail();
        if ($community->status !== 'approved') { return back()->with('error','Community not available.'); }
        $row = CommunityMember::firstOrCreate([
            'community_id' => $community->id,
            'user_id' => Auth::id(),
        ], [
            'role' => 'member',
            'status' => 'approved',
        ]);
        if ($row->status !== 'approved') { $row->status = 'approved'; $row->save(); }
        return back()->with('success','Joined community');
    }

    public function leave($slug)
    {
        if (!Auth::check()) return redirect()->route('login');
        $community = Community::where('slug',$slug)->firstOrFail();
        CommunityMember::where('community_id',$community->id)->where('user_id',Auth::id())->delete();
        return back()->with('success','Left community');
    }

    // ===== JSON API endpoints for chat/messages page integration =====
    public function apiIndex(Request $request)
    {
        $userId = Auth::id();
        $communities = Community::approved()
            ->withCount(['approvedMembers'])
            ->addSelect(['last_message_at' => CommunityMessage::selectRaw('MAX(created_at)')->whereColumn('community_id','communities.id')])
            ->orderBy('name')
            ->get();
        $joined = [];
        if($userId){
            $joined = CommunityMember::where('user_id', $userId)
                ->pluck('status','community_id')->toArray();
        }
        $data = $communities->map(function($c) use ($joined){
            // Normalize cover image URL for frontend display
            $image = $c->cover_image;
            if ($image) {
                $isAbsolute = (stripos($image, 'http://') === 0) || (stripos($image, 'https://') === 0) || (stripos($image, '//') === 0);
                if (!$isAbsolute) {
                    $path = ltrim($image, '/');
                    if (stripos($path, 'public/') === 0) { $path = substr($path, 7); }
                    if (stripos($path, 'storage/') !== 0) {
                        $image = asset('storage/'.$path);
                    } else {
                        $image = '/'.$path;
                    }
                }
            } else {
                // Provide a consistent default image so frontend doesn't rely on fragile fallbacks
                $image = asset('images/avatar5.png');
            }
            return [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'description' => $c->description,
                'image' => $image,
                'members' => (int) ($c->approved_members_count ?? 0),
                'joined' => isset($joined[$c->id]) && $joined[$c->id] === 'approved',
                'last_message_at' => $c->last_message_at ? Carbon::parse($c->last_message_at)->toIso8601String() : null,
            ];
        });
        return response()->json(['data' => $data]);
    }

    public function apiStore(Request $request)
    {
        if(!Auth::check()) return response()->json(['message' => 'Unauthenticated'], 401);
        $data = $request->validate([
            'name' => ['required','string','max:120','unique:communities,name'],
            'description' => ['nullable','string','max:800'],
            'cover_image' => ['nullable','url','max:255'],
            'cover_image_file' => ['nullable','image','mimes:jpg,jpeg,png,webp,gif','max:2048'],
        ]);
        $slug = Str::slug($data['name']);
        $base = $slug; $i = 2; while(Community::where('slug',$slug)->exists()){ $slug = $base.'-'.$i; $i++; }
        $cover = $data['cover_image'] ?? null;
        if ($request->hasFile('cover_image_file')) {
            // Store on public disk for serving via /storage link
            $path = $request->file('cover_image_file')->store('communities/covers', 'public');
            $cover = asset('storage/'.$path);
        }
        try {
            $community = Community::create([
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'cover_image' => $cover,
                'created_by' => Auth::id(),
                'status' => 'pending',
            ]);
        } catch(\Illuminate\Database\QueryException $e) {
            // Handle unique constraint violations gracefully
            if((int)($e->errorInfo[1] ?? 0) === 1062){
                return response()->json(['message' => 'A community with this name already exists'], 422);
            }
            throw $e;
        }
        CommunityMember::create([
            'community_id' => $community->id,
            'user_id' => Auth::id(),
            'role' => 'owner',
            'status' => 'pending',
        ]);
        return response()->json([
            'data' => [
                'id' => $community->id,
                'name' => $community->name,
                'slug' => $community->slug,
                'description' => $community->description,
                'image' => $community->cover_image,
                'joined' => true,
                'status' => $community->status,
            ],
            'message' => 'Community created and pending approval.'
        ], 201);
    }

    public function apiJoin(Community $community)
    {
        if(!Auth::check()) return response()->json(['message' => 'Unauthenticated'], 401);
        if($community->status !== 'approved') return response()->json(['message' => 'Community not available'], 422);
        $row = CommunityMember::firstOrCreate(
            ['community_id' => $community->id, 'user_id' => Auth::id()],
            ['role' => 'member', 'status' => 'approved']
        );
        if($row->status !== 'approved'){
            $row->status = 'approved';
            $row->save();
        }
        return response()->json(['message' => 'Joined', 'community' => $community->slug]);
    }

    public function apiLeave(Community $community)
    {
        if(!Auth::check()) return response()->json(['message' => 'Unauthenticated'], 401);
        CommunityMember::where('community_id',$community->id)->where('user_id',Auth::id())->delete();
        return response()->json(['message' => 'Left', 'community' => $community->slug]);
    }
}
