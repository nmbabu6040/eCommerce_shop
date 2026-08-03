<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $existing = Subscriber::where('email', $request->email)->first();

        if ($existing) {
            if (!$existing->is_active) {
                $existing->update(['is_active' => true]);
                return back()->with('success', 'Welcome back! You are subscribed again.');
            }
            return back()->with('error', 'This email is already subscribed.');
        }

        Subscriber::create(['email' => $request->email]);

        return back()->with('success', 'Thank you for subscribing!');
    }
}
