<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WelcomeMessage;
use Illuminate\Support\Facades\Storage;

class WelcomeMessageController extends Controller
{
    public function create()
    {
        $welcomeMessage = WelcomeMessage::first();
        return view('admin.welcome_message.create', compact('welcomeMessage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:200',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_enable' => 'required|in:0,1',
        ]);

        $welcomeMessage = WelcomeMessage::first();

        $imagePath = null;
        if ($request->hasFile('image')) {
            if ($welcomeMessage && $welcomeMessage->image_path) {
                Storage::delete('public/' . $welcomeMessage->image_path);
            }
            $imagePath = $request->file('image')->store('welcome_messages', 'public');
        } elseif ($welcomeMessage && $welcomeMessage->image_path) {
            $imagePath = $welcomeMessage->image_path;
        }

        $data = [
            'message' => $validated['message'],
            'image_path' => $imagePath,
            'is_enable' => $request->input('is_enable', 0),
        ];

        if ($welcomeMessage) {
            $welcomeMessage->update($data);
            $message = 'Welcome message created successfully!';
        } else {
            WelcomeMessage::create($data);
            $message = 'Welcome message created successfully!';
        }

        return redirect()->back()->with('success', $message);
    }
}
