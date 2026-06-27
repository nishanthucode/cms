<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\AboutTimeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $about     = AboutUs::first() ?? new AboutUs();
        $timelines = AboutTimeline::orderBy('year')->get();
        return view('admin.about.index', compact('about', 'timelines'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'description'      => 'required|string',
            'vision'           => 'nullable|string',
            'vision_image'     => 'nullable|image|max:3072',
            'mission'          => 'nullable|string',
            'mission_image'    => 'nullable|image|max:3072',
            'founder_intro'    => 'nullable|string',
            'hero_title'       => 'nullable|string',
            'hero_description' => 'nullable|string',
            'image'            => 'nullable|image|max:3072',
        ]);

        $about = AboutUs::first() ?? new AboutUs();

        if ($request->hasFile('image')) {
            if ($about->image_path) Storage::disk('public')->delete($about->image_path);
            $data['image_path'] = $request->file('image')->store('about', 'public');
        }

        if ($request->hasFile('vision_image')) {
            if ($about->vision_image_path) Storage::disk('public')->delete($about->vision_image_path);
            $data['vision_image_path'] = $request->file('vision_image')->store('about', 'public');
        }

        if ($request->hasFile('mission_image')) {
            if ($about->mission_image_path) Storage::disk('public')->delete($about->mission_image_path);
            $data['mission_image_path'] = $request->file('mission_image')->store('about', 'public');
        }

        $about->fill($data)->save();

        return back()->with('success', 'About Us updated successfully.');
    }

    /* ── Timelines ── */
    public function storeTimeline(Request $request)
    {
        $data = $request->validate([
            'year'          => 'required|integer|min:1900|max:2099',
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'display_order' => 'nullable|integer',
        ]);
        AboutTimeline::create($data);
        return back()->with('success', 'Timeline entry added.');
    }

    public function destroyTimeline(AboutTimeline $timeline)
    {
        $timeline->delete();
        return back()->with('success', 'Timeline entry deleted.');
    }
}
