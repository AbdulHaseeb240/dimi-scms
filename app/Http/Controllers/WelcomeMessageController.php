<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WelcomeMessage;
use Illuminate\Support\Facades\Log;
use App\Models\WelcomeMessageDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Services\KpisApiService;


class WelcomeMessageController extends Controller
{
    protected $kpisApiService;
    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        $this->middleware('permission:welcome-message-create', ['only' => ['create']]);
        $this->middleware('permission:welcome-message-store', ['only' => ['store']]);
    }

    public function create()
    {
        $welcomeMessages = WelcomeMessage::with('welcome_message_details')->get();

        $response   = $this->kpisApiService->getLanguages();
        $languages  = [];

        if ($response['status'] === 'success') {

            $apiLanguages = $response['data'] ?? [];

            $languages = array_map(function ($lang) {
                return [
                    'lang' => $lang['lang']
                        ?? ($lang['code'] ?? ''),
                    'name' => $lang['name'] ?? '',
                ];
            }, $apiLanguages);
        }

        return view('admin.welcome-message.create', [
            'welcomeMessages' => $welcomeMessages,
            'languages'       => $languages,
            'existingMessages' => $welcomeMessages->flatMap->welcome_message_details,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'messages' => 'required|array|min:1',
                'messages.*.language' => 'required',
                'messages.*.message' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'is_enable' => 'required|in:0,1',
            ],
            [
                'messages.*.message' => 'The message field must not be greater than 200 characters',
                'messages.*.language' => 'Language is invalid',
            ]
        );

        $imagePath = null;

        $oldMessage = WelcomeMessage::withTrashed()->latest()->first();
        if ($oldMessage && $oldMessage->image_path) {
            $imagePath = $oldMessage->image_path;
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('welcome_images'), $imageName);
            $imagePath = 'welcome_images/' . $imageName;
        }

        $existingMessages = WelcomeMessage::with('welcome_message_details')->get();
        foreach ($existingMessages as $msg) {
            foreach ($msg->welcome_message_details as $detail) {
                $detail->delete();
            }
            $msg->delete();
        }

        $msg = new WelcomeMessage();
        $msg->is_enable = $validated['is_enable'];
        $msg->image_path = $imagePath; 
        $msg->save();

        foreach ($request->messages as $messageData) {
            WelcomeMessageDetail::create([
                'welcome_message_id' => $msg->id,
                'language' => $messageData['language'],
                'message' => $messageData['message'],
            ]);
        }

        return redirect()->back()->with('success', 'Welcome message saved successfully!');
    }
}
