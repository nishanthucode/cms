<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index() {
        return view('admin.testimonials.index', ['testimonials' => Testimonial::latest()->paginate(20)]);
    }
    public function create() { return view('admin.testimonials.form'); }
    public function store(Request $request) {
        $data = $request->validate([
            'client_name'  => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'review'       => 'required|string',
            'rating'       => 'required|integer|min:1|max:5',
            'photo'        => 'nullable|image|max:1024',
            'is_approved'  => 'nullable|boolean',
        ]);
        if ($request->hasFile('photo')) $data['photo_path'] = $request->file('photo')->store('testimonials', 'public');
        $data['is_approved'] = $request->boolean('is_approved');
        Testimonial::create($data);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added.');
    }
    public function edit(Testimonial $testimonial) { return view('admin.testimonials.form', compact('testimonial')); }
    public function update(Request $request, Testimonial $testimonial) {
        $data = $request->validate([
            'client_name'  => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'review'       => 'required|string',
            'rating'       => 'required|integer|min:1|max:5',
            'photo'        => 'nullable|image|max:1024',
            'is_approved'  => 'nullable|boolean',
        ]);
        if ($request->hasFile('photo')) {
            if ($testimonial->photo_path) Storage::disk('public')->delete($testimonial->photo_path);
            $data['photo_path'] = $request->file('photo')->store('testimonials', 'public');
        }
        $data['is_approved'] = $request->boolean('is_approved');
        $testimonial->update($data);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }
    public function destroy(Testimonial $testimonial) {
        if ($testimonial->photo_path) Storage::disk('public')->delete($testimonial->photo_path);
        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted.');
    }
    public function toggleApproval(Testimonial $testimonial) {
        $testimonial->update(['is_approved' => !$testimonial->is_approved]);
        return back()->with('success', 'Approval status updated.');
    }
}
