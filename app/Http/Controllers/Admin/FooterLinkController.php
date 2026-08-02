<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterLink;
use Illuminate\Http\Request;

class FooterLinkController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'group' => 'required|string|max:100',
            'title' => 'required|string|max:100',
            'url' => 'required|string|max:255',
        ]);

        FooterLink::create($request->only('group', 'title', 'url'));

        return back()->with('success', 'Footer link added.');
    }

    public function destroy(FooterLink $footerLink)
    {
        $footerLink->delete();
        return back()->with('success', 'Footer link removed.');
    }
}
