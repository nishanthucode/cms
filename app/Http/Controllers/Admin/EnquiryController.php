<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index()
    {
        $enquiries = Enquiry::latest()->paginate(20);
        return view('admin.enquiries.index', compact('enquiries'));
    }

    public function show(Enquiry $enquiry)
    {
        if ($enquiry->status === 'new') {
            $enquiry->update(['status' => 'read']);
        }
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function updateStatus(Request $request, Enquiry $enquiry)
    {
        $request->validate(['status' => 'required|in:new,read,replied,closed']);
        $enquiry->update(['status' => $request->status]);
        return back()->with('success', 'Status updated.');
    }

    public function export()
    {
        $enquiries = Enquiry::latest()->get();

        $csv = "Name,Email,Phone,Service,Message,Status,Date\n";
        foreach ($enquiries as $e) {
            $csv .= implode(',', [
                '"' . $e->name . '"',
                '"' . $e->email . '"',
                '"' . ($e->phone ?? '') . '"',
                '"' . ($e->service_interest ?? '') . '"',
                '"' . str_replace('"', '""', $e->message) . '"',
                '"' . $e->status . '"',
                '"' . $e->created_at->format('d/m/Y H:i') . '"',
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="enquiries_' . now()->format('Ymd') . '.csv"',
        ]);
    }
}
