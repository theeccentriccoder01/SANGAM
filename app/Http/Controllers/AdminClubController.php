<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminClubController extends Controller
{
    public function index()
    {
        $clubs = Club::query()
            ->withCount(['activeMembers as members_count'])
            ->orderBy('name')
            ->paginate(20);
        return view('admin.clubs.index', compact('clubs'));
    }

    public function create()
    {
        return view('admin.clubs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255','unique:clubs,slug'],
            'faculty_name' => ['nullable','string','max:255'],
            'short_description' => ['nullable','string','max:280'],
            'description' => ['nullable','string'],
            'logo_image' => ['nullable','file','image','max:4096'],
            'cover_image' => ['nullable','file','image','max:8192'],
            'gallery' => ['nullable','array'],
            'gallery.*' => ['file','image','max:8192'],
            'events' => ['nullable','array'],
            'events.*' => ['nullable','string','max:200'],
            'is_active' => ['nullable','boolean'],
        ]);
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $data['is_active'] = (bool)($data['is_active'] ?? true);

        // Upload files
        if ($request->hasFile('logo_image')) {
            $data['logo_image'] = $request->file('logo_image')->store('clubs/logos', 'public');
        } else {
            unset($data['logo_image']);
        }
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('clubs/covers', 'public');
        } else {
            unset($data['cover_image']);
        }

        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('clubs/gallery', 'public');
            }
        }
        $data['gallery_json'] = $galleryPaths;
        $data['events_json'] = array_values(array_filter($data['events'] ?? [], fn($v)=>trim($v) !== ''));
        unset($data['events'], $data['gallery']);

        Club::create($data);
        return redirect()->route('admin.clubs.index')->with('success','Club created.');
    }

    public function edit(Club $club)
    {
        return view('admin.clubs.edit', compact('club'));
    }

    public function update(Request $request, Club $club)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:clubs,slug,'.$club->id],
            'faculty_name' => ['nullable','string','max:255'],
            'short_description' => ['nullable','string','max:280'],
            'description' => ['nullable','string'],
            'logo_image' => ['nullable','file','image','max:4096'],
            'cover_image' => ['nullable','file','image','max:8192'],
            'gallery' => ['nullable','array'],
            'gallery.*' => ['file','image','max:8192'],
            'events' => ['nullable','array'],
            'events.*' => ['nullable','string','max:200'],
            'is_active' => ['nullable','boolean'],
        ]);
        $data['is_active'] = (bool)($data['is_active'] ?? false);

        if ($request->hasFile('logo_image')) {
            $data['logo_image'] = $request->file('logo_image')->store('clubs/logos', 'public');
        } else {
            unset($data['logo_image']);
        }
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('clubs/covers', 'public');
        } else {
            unset($data['cover_image']);
        }

        $galleryPaths = $club->gallery_json ?: [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('clubs/gallery', 'public');
            }
        }
        $data['gallery_json'] = $galleryPaths;
        $data['events_json'] = array_values(array_filter($data['events'] ?? [], fn($v)=>trim($v) !== ''));
        unset($data['events'], $data['gallery']);

        $club->update($data);
        return redirect()->route('admin.clubs.index')->with('success','Club updated.');
    }

    public function destroy(Club $club)
    {
        $club->delete();
        return redirect()->route('admin.clubs.index')->with('success','Club deleted.');
    }
}
