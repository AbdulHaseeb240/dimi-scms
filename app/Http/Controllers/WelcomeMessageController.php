<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WelcomeMessage;
use Illuminate\Support\Facades\File;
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_enable' => 'required|in:0,1',
        ]);

        $welcomeMessage = WelcomeMessage::first();
        $imagePath = $welcomeMessage?->image_path;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($imagePath && File::exists(public_path($imagePath))) {
                File::delete(public_path($imagePath));
            }
            // Store new image in public/welcome_images
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('welcome_images'), $imageName);
            $imagePath = 'welcome_images/' . $imageName;
        }

        // Use updateOrCreate to handle both create and update
        WelcomeMessage::updateOrCreate(
            ['id' => $welcomeMessage?->id],
            [
                'message' => $validated['message'],
                'image_path' => $imagePath,
                'is_enable' => $validated['is_enable'],
            ]
        );

        return redirect()->back()->with('success', 'Welcome message saved successfully!');
    }
}
