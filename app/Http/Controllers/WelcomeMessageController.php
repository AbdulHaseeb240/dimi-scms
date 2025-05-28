<?php

namespace App\Http\Controllers;

use App\Models\WelcomeMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $welcomeMessage = WelcomeMessage::get();
        return view('admin.welcome-message.create', compact('welcomeMessage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'messages' => 'required|array|min:1',
            'messages.*.language' => 'required|in:en,ur',
            'messages.*.message' => 'required|string|max:200',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_enable' => 'required|in:0,1',
        ]);

        $imagePath = null;
        $userId = Auth::id();


        $existingMessage = WelcomeMessage::first();
        $imagePath = $existingMessage?->image_path;

        if ($request->hasFile('image')) {
            if ($imagePath && File::exists(public_path($imagePath))) {
                File::delete(public_path($imagePath));
            }
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('welcome_images'), $imageName);
            $imagePath = 'welcome_images/' . $imageName;
        }

        foreach ($validated['messages'] as $messageData) {
            WelcomeMessage::updateOrCreate(
                ['language' => $messageData['language']],
                [
                    'message' => $messageData['message'],
                    'image_path' => $imagePath,
                    'is_enable' => $validated['is_enable'],
                    'created_by' =>  $userId,

                ]
            );
        }

        return redirect()->back()->with('success', 'Welcome messages saved successfully!');
    }
}
