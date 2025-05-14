<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WelcomeMessage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class WelcomeMessageController extends Controller
{

    public function __construct()
    {

        $this->middleware('permission:welcome-message-create', ['only' => ['create']]);
        $this->middleware('permission:welcome-message-store', ['only' => ['store']]);

    }
    public function create()
    {
        $welcomeMessage = WelcomeMessage::first();
        return view('admin.welcome-message.create', compact('welcomeMessage'));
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
            if ($imagePath && File::exists(public_path($imagePath))) {
                File::delete(public_path($imagePath));
            }
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('welcome_images'), $imageName);
            $imagePath = 'welcome_images/' . $imageName;
        }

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
