<?php

namespace App\Http\Controllers;

use App\Models\WelcomeMessage;
use App\Models\WelcomeMessageDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $response = $this->kpisApiService->getLanguages();
        $welcomeMessages = WelcomeMessage::with('welcome_message_details')->get();
        return view('admin.welcome-message.create')
            ->with('languages', $response['data'])
            ->with('welcomeMessages', $welcomeMessages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'messages' => 'required|array|min:1',
                'messages.*.language' => 'required|in:en,ur',
                'messages.*.message' => 'required|string|max:200',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'is_enable' => 'required|in:0,1',
            ],
            [
                'messages.*.message' => 'The message field must not be greater than 200 characters',
            ]
        );

        $imagePath = null;
        $userId = Auth::id();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('welcome_images'), $imageName);
            $imagePath = 'welcome_images/' . $imageName;
        }

        $msg = WelcomeMessage::firstOrNew(['created_by' => $userId]);

        $msg->is_enable = $validated['is_enable'];
        $msg->created_by = $userId;

        if ($imagePath) {
            $msg->image_path = $imagePath;
        }

        $msg->save();

        WelcomeMessageDetail::where('welcome_message_id', $msg->id)->delete();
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
