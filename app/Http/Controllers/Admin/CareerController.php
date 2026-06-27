<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CareerController extends Controller
{
    public function index() {
        $jobs = JobListing::withCount('applications')->latest()->paginate(15);
        return view('admin.careers.index', compact('jobs'));
    }
    public function create() { return view('admin.careers.form'); }
    public function store(Request $request) {
        $data = $request->validate([
            'title'               => 'required|string|max:255',
            'description'         => 'required|string',
            'location'            => 'required|string|max:255',
            'experience_required' => 'required|string|max:255',
            'is_active'           => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        JobListing::create($data);
        return redirect()->route('admin.careers.index')->with('success', 'Job listing created.');
    }
    public function edit(JobListing $career) { return view('admin.careers.form', ['job' => $career]); }
    public function update(Request $request, JobListing $career) {
        $data = $request->validate([
            'title'               => 'required|string|max:255',
            'description'         => 'required|string',
            'location'            => 'required|string|max:255',
            'experience_required' => 'required|string|max:255',
            'is_active'           => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $career->update($data);
        return redirect()->route('admin.careers.index')->with('success', 'Job updated.');
    }
    public function destroy(JobListing $career)
{
    $career->delete();
    return redirect()->route('admin.careers.index')->with('success', 'Job deleted.');
}
public function destroyApplication(JobApplication $application)
{
    $careerId = $application->job_listing_id;
    $application->delete();
    return redirect()->route('admin.careers.applications', $careerId)
                     ->with('success', 'Application deleted.');
}
    public function applications(JobListing $career) {
        $applications = $career->applications()->latest()->paginate(20);
        return view('admin.careers.applications', compact('career', 'applications'));
    }
    public function updateApplicationStatus(Request $request, JobApplication $application) {
        $request->validate(['status' => 'required|in:new,reviewed,shortlisted,rejected']);
        $application->update(['status' => $request->status]);
        return back()->with('success', 'Status updated.');
    }
}
