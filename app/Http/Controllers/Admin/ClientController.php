<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index() {
        return view('admin.clients.index', ['clients' => Client::orderBy('display_order')->paginate(20)]);
    }
    public function create() { return view('admin.clients.form'); }
    public function store(Request $request) {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'logo'          => 'required|image|max:1024',
            'website_url'   => 'nullable|url',
            'display_order' => 'nullable|integer|min:1',
            'is_active'     => 'nullable|boolean',
        ]);
        $data['logo_path'] = $request->file('logo')->store('clients', 'public');
        $data['is_active'] = $request->boolean('is_active');
        Client::create($data);
        return redirect()->route('admin.clients.index')->with('success', 'Client added.');
    }
    public function edit(Client $client) { return view('admin.clients.form', compact('client')); }
    public function update(Request $request, Client $client) {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'logo'          => 'nullable|image|max:1024',
            'website_url'   => 'nullable|url',
            'display_order' => 'nullable|integer|min:1',
            'is_active'     => 'nullable|boolean',
        ]);
        if ($request->hasFile('logo')) {
            if ($client->logo_path) Storage::disk('public')->delete($client->logo_path);
            $data['logo_path'] = $request->file('logo')->store('clients', 'public');
        }
        $data['is_active'] = $request->boolean('is_active');
        $client->update($data);
        return redirect()->route('admin.clients.index')->with('success', 'Client updated.');
    }
    public function destroy(Client $client) {
        if ($client->logo_path) Storage::disk('public')->delete($client->logo_path);
        $client->delete();
        return back()->with('success', 'Client deleted.');
    }
}
