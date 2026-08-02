<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\FooterLink;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            // Branding
            'site_name' => Setting::get('site_name', 'MyShop'),
            'tagline' => Setting::get('tagline', ''),
            'header_logo' => Setting::get('header_logo'),
            'footer_logo' => Setting::get('footer_logo'),
            'favicon' => Setting::get('favicon'),

            // About / Author
            'author_name' => Setting::get('author_name', ''),
            'author_image' => Setting::get('author_image'),
            'about_text' => Setting::get('about_text', ''),

            // Contact
            'contact_email' => Setting::get('contact_email', ''),
            'contact_phone' => Setting::get('contact_phone', ''),
            'address' => Setting::get('address', ''),

            // Social
            'facebook_url' => Setting::get('facebook_url', ''),
            'instagram_url' => Setting::get('instagram_url', ''),
            'twitter_url' => Setting::get('twitter_url', ''),
            'youtube_url' => Setting::get('youtube_url', ''),
            'linkedin_url' => Setting::get('linkedin_url', ''),
            'whatsapp_number' => Setting::get('whatsapp_number', ''),

            // Shipping
            'shipping_cost' => Setting::get('shipping_cost', 60),
            'free_shipping_threshold' => Setting::get('free_shipping_threshold', ''),
            'currency_symbol' => Setting::get('currency_symbol', '৳'),

            // Footer
            'footer_about_text' => Setting::get('footer_about_text', ''),
            'footer_text' => Setting::get('footer_text', 'All rights reserved.'),
        ];

        $footerLinks = FooterLink::orderBy('group')->orderBy('sort_order')->get()->groupBy('group');

        return view('admin.settings.index', compact('settings', 'footerLinks'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'header_logo' => 'nullable|image|mimes:jpeg,jpg,png,webp,svg|max:2048',
            'footer_logo' => 'nullable|image|mimes:jpeg,jpg,png,webp,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:512',

            'author_name' => 'nullable|string|max:255',
            'author_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'about_text' => 'nullable|string',

            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',

            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'whatsapp_number' => 'nullable|string|max:20',

            'shipping_cost' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'currency_symbol' => 'required|string|max:5',

            'footer_about_text' => 'nullable|string',
            'footer_text' => 'nullable|string',
        ]);

        $textFields = [
            'site_name',
            'tagline',
            'author_name',
            'about_text',
            'contact_email',
            'contact_phone',
            'address',
            'facebook_url',
            'instagram_url',
            'twitter_url',
            'youtube_url',
            'linkedin_url',
            'whatsapp_number',
            'shipping_cost',
            'free_shipping_threshold',
            'currency_symbol',
            'footer_about_text',
            'footer_text',
        ];

        foreach ($textFields as $field) {
            Setting::set($field, $request->$field);
        }

        $imageFields = ['header_logo', 'footer_logo', 'favicon', 'author_image'];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                Setting::set($field, $request->file($field)->store('settings', 'public'));
            }
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
