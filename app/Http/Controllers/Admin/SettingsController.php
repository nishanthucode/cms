<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use App\Models\SocialMediaSetting;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function contact()
    {
        // Load this user's contact setting (scoped by BelongsToUser)
        $setting = ContactSetting::first() ?? new ContactSetting();
        return view('admin.settings.contact', compact('setting'));
    }

    public function updateContact(Request $request)
    {
        $data = $request->validate([
            'address' => 'nullable|string',
            'phone_primary' => 'nullable|string|max:20',
            'phone_secondary' => 'nullable|string|max:20',
            'email_primary' => 'nullable|email',
            'email_secondary' => 'nullable|email',
            'map_embed_code' => 'nullable|string',
        ]);

        // Find this user's own row (global scope already filters by user_id)
        $setting = ContactSetting::first();
        if ($setting) {
            $setting->update($data);
        } else {
            ContactSetting::create($data); // user_id auto-set by trait
        }

        return back()->with('success', 'Contact settings saved.');
    }

    public function social()
    {
        $setting = SocialMediaSetting::first() ?? new SocialMediaSetting();
        return view('admin.settings.social', compact('setting'));
    }

    public function updateSocial(Request $request)
    {
        $data = $request->validate([
            'facebook' => ['nullable', 'url', 'regex:/^https?:\/\/(www\.)?facebook\.com/i'],
            'instagram' => ['nullable', 'url', 'regex:/^https?:\/\/(www\.)?instagram\.com/i'],
            'linkedin' => ['nullable', 'url', 'regex:/^https?:\/\/(www\.)?linkedin\.com/i'],
            'twitter' => ['nullable', 'url', 'regex:/^https?:\/\/(www\.)?(twitter\.com|x\.com)/i'],
            'youtube' => ['nullable', 'url', 'regex:/^https?:\/\/(www\.)?(youtube\.com|youtu\.be)/i'],
            'whatsapp' => ['nullable', 'url', 'regex:/^https?:\/\/(www\.)?(wa\.me|whatsapp\.com)/i'],
        ], [
            'facebook.regex' => 'The Facebook link must be a valid Facebook URL.',
            'instagram.regex' => 'The Instagram link must be a valid Instagram URL.',
            'linkedin.regex' => 'The LinkedIn link must be a valid LinkedIn URL.',
            'twitter.regex' => 'The Twitter link must be a valid Twitter/X URL.',
            'youtube.regex' => 'The YouTube link must be a valid YouTube URL.',
            'whatsapp.regex' => 'The WhatsApp link must be a valid WhatsApp URL.',
        ]);

        $setting = SocialMediaSetting::first();
        if ($setting) {
            $setting->update($data);
        } else {
            SocialMediaSetting::create($data);
        }

        return back()->with('success', 'Social links saved.');
    }
}
