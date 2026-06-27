<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::withCount('images')->latest()->get();
        return view('admin.gallery.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.gallery.form');
        
    }

    public function store(Request $request)
    {
        // If uploading into existing album
        if ($request->album_id) {
            $album = GalleryAlbum::findOrFail($request->album_id);
            if ($request->hasFile('images')) {
                $count = $album->images()->count();
                foreach ($request->file('images') as $i => $img) {
                    $album->images()->create([
                        'image_path'    => $img->store('gallery', 'public'),
                        'caption'       => $request->captions[$i] ?? null,
                        'display_order' => $count + $i,
                    ]);
                }
            }
            return redirect()->route('admin.gallery.show', $album)->with('success', 'Images uploaded.');
        }

        // Creating new album
        $request->validate([
            'name' => 'required|string|max:255|unique:gallery_albums,name',
            'images.*' => 'nullable|image|max:3072'
        ]);
        $album = GalleryAlbum::create(['name' => $request->name, 'slug' => Str::slug($request->name)]);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                $album->images()->create([
                    'image_path'    => $img->store('gallery', 'public'),
                    'caption'       => $request->captions[$i] ?? null,
                    'display_order' => $i,
                ]);
            }
        }
        return redirect()->route('admin.gallery.index')->with('success', 'Album created.');
    }

    public function show(GalleryAlbum $gallery)
    {
        $images = $gallery->images()->orderBy('display_order')->get();
        return view('admin.gallery.show', ['album' => $gallery, 'images' => $images]);
    }

    public function edit(GalleryAlbum $gallery)
    {
        return view('admin.gallery.form', compact('gallery'));
    }

    public function update(Request $request, GalleryAlbum $gallery)
    {
        $request->validate(['name' => 'required|string|max:255|unique:gallery_albums,name,' . $gallery->id]);
        $gallery->update(['name' => $request->name, 'slug' => Str::slug($request->name)]);
        return redirect()->route('admin.gallery.index')->with('success', 'Album updated.');
    }

    public function destroyAlbum(GalleryAlbum $gallery)
    {
        foreach ($gallery->images as $img) Storage::disk('public')->delete($img->image_path);
        $gallery->delete();
        return back()->with('success', 'Album deleted.');
    }

    public function destroyImage(GalleryImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return back()->with('success', 'Image deleted.');
    }

    /* ── AJAX: drag-to-reorder ── */
    public function reorder(Request $request)
    {
        $request->validate(['ids' => 'required|array']);
        foreach ($request->ids as $order => $id) {
            GalleryImage::where('id', $id)->update(['display_order' => $order]);
        }
        return response()->json(['success' => true]);
    }

    /* ── AJAX: update caption ── */
    public function updateCaption(Request $request, GalleryImage $image)
    {
        $request->validate(['caption' => 'nullable|string|max:255']);
        $image->update(['caption' => $request->caption]);
        return response()->json(['success' => true]);
    }
}
