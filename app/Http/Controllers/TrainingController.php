<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\{Training, TrainingContentTranslation};

use Illuminate\Http\{Request};
use Yajra\DataTables\DataTables;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Training\{UpdateTrainingRules, StoreTrainingRules};
use App\Services\KpisApiService;

class TrainingController extends Controller
{

    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        $this->middleware('permission:training-create', ['only' => ['user_form', 'save_user']]);

        // Permissions for 'training-list', 'training-create', 'training-edit', and 'training-delete'
        $this->middleware('permission:training-list|training-create|training-edit|training-delete', ['only' => ['index', 'store']]);

        // Specific permission for 'training-create'
        $this->middleware('permission:training-create', ['only' => ['create']]);

        $this->middleware('permission:training-store', ['only' => ['store']]);

        // Specific permission for 'training-edit'
        $this->middleware('permission:training-edit', ['only' => ['edit']]);

        $this->middleware('permission:training-show', ['only' => ['show']]);

        $this->middleware('permission:training-update', ['only' => ['update']]);

        $this->middleware('permission:update-status', ['only' => ['update']]);

        // Specific permission for 'training-delete'
        $this->middleware('permission:training-language-destroy', ['only' => ['deleteTranslation']]);
        $this->middleware('permission:training-destroy', ['only' => ['destroy']]);
    }
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        if ($request->ajax()) {
            $query = Training::with('creator', 'translations')->get();
            return DataTables::of($query)
                ->addColumn('title', function ($training) {
                    return $training->translations
                        ->pluck('title')
                        ->implode(', ');
                })
                ->addColumn('language', function ($training) {
                    return $training->translations
                        ->pluck('language')
                        ->implode(', ');
                })
                ->addColumn('created_by', function ($training) {
                    return $training->creator ? $training->creator->username : 'N/A';
                })
                ->addColumn('status', function ($training) {
                    $checked = $training->is_enable ? 'checked' : '';
                    $id = 'check_' . $training->id;
                    return '<div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                        <div class="switch-primary switch-unchecked-primary switch-border-primary swich-size2 my-3">
                            <input class="toggle" id="' . $id . '" ' . $checked . ' data-id="' . $training->id . '" type="checkbox">
                            <label class="text-dark" for="' . $id . '"></label>
                        </div>
                    </div>';
                })
                ->addColumn('action', function ($training) {

                    return '<a href="' . route('training.edit', $training->id) . '"  class="btn btn-light-success icon-btn b-r-4" style="margin:2px;">
                                <i class="ti ti-edit text-success"></i>
                            </a>
                            <form action="' . route('training.destroy', $training->id) . '"   method="POST" style="display:inline-block;" onsubmit="return confirm(\'Are you sure you want to delete this training?\');">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-light-danger icon-btn b-r-4" style="margin:2px;">
                                    <i class="ti ti-trash text-danger"></i>
                                </button>
                            </form>';
                })


                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('admin.training.list');
    }

    public function update_status(Request $request)
    {
        $id = $request->input('id');
        $status = $request->input('status');

        // Example update
        $training = Training::find($id);
        if ($training) {
            $training->is_enable = $status;
            $training->save();

            return response()->json(['message' => 'Status updated successfully']);
        }

        return response()->json(['message' => 'Training not found'], 404);
    }

    public function create(Request $request)
    {
        $response = $this->kpisApiService->getLanguages();
        return view('admin.training.create')->with('languages', $response['data']);
    }


    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'link' => 'required|url',
            'is_enable' => 'nullable|boolean',
            'language' => 'required|array|min:1',
            'language.*' => 'required|string|max:5',
            'title' => 'required|array|min:1',
            'title.*' => 'required|string|max:255',
        ], [
            'link.required' => 'The link field is required.',
            'link.url' => 'The link must be a valid URL.',

            'language.required' => 'At least one language is required.',
            'language.*.required' => 'Each language is required.',
            'language.*.string' => 'Each language must be a string.',

            'title.required' => 'At least one title is required.',
            'title.*.required' => 'Each title is required.',
            'title.*.string' => 'Each title must be a valid string.',
        ]);
        // Create the parent record
        $training = new Training();
        $training->link = $request->link;
        $training->is_enable = $request->input('is_enable', 0);
        $training->created_date = now();
        $training->created_by = Auth::id();
        $training->save();

        // Insert translations in child table
        foreach ($request->language as $k => $language) {
            TrainingContentTranslation::create([
                'training_content_id' => $training->id,
                'language' => $language,
                'title' => $request->title[$k],
            ]);
        }

        return redirect()->route('training.index')->with('success', 'Training created successfully.');
    }



    /**
     * Display the specified resource.
     */
    public function show()
    {
        $locale = session()->get('app_locale');

        $trainings = Training::with([
            'translations' => function ($query) use ($locale) {
                $query->where('language', $locale);
            }
        ])->where('is_enable', 1)->get();
        return view('admin.training.show', compact('trainings'));
    }

    public function edit(string $id, Request $request)
    {
        $training = Training::with('translations')->find($id);
        if (!$training) {
            return redirect()->route('training.index')->with('error', 'Training record not found.');
        }
        $response = $this->kpisApiService->getLanguages();

        // Pass translation and training to view
        return view('admin.training.edit', [
            'training' => $training,
            'languages' => $response['data'],
        ]);
    }

    public function update(Request $request, $id)
    {
        // 1️⃣ Validation – same flat structure jis tarah form bhej raha hai
        $request->validate([
            'link' => 'required|url',
            'is_enable' => 'nullable|boolean',
            'language' => 'required|array|min:1',
            'language.*' => 'required|string|max:5',
            'title' => 'required|array|min:1',
            'title.*' => 'required|string|max:255',
        ], [
            'link.required' => 'The link field is required.',
            'link.url' => 'The link must be a valid URL.',

            'language.required' => 'At least one language is required.',
            'language.*.required' => 'Each language is required.',
            'language.*.string' => 'Each language must be a string.',

            'title.required' => 'At least one title is required.',
            'title.*.required' => 'Each title is required.',
            'title.*.string' => 'Each title must be a valid string.',
        ]);

        // 2️⃣ Parent record update
        $training = Training::with('translations')->findOrFail($id);
        $training->link = $request->link;               // single link for all
        $training->is_enable = $request->is_enable;
        $training->modify_date = now();
        $training->modify_by = auth()->id();
        $training->save();

        // 3️⃣ Loop through language/title arrays
        $languages = $request->language;
        $titles = $request->title;      // ['English title', 'Urdu title', ...]

        foreach ($languages as $idx => $lang) {
            $titleText = $titles[$idx] ?? null;
            if (!$titleText) {
                continue; // skip if title missing
            }

            // Try to find existing translation, otherwise create new
            $translation = $training->translations
                ->firstWhere('language', $lang) ?? new TrainingContentTranslation([
                    'training_content_id' => $training->id,
                    'language' => $lang,
                ]);

            $translation->title = $titleText;
            $translation->save();
        }

        // 4️⃣ (Optional) Remove translations that user deleted in the form
        $training->translations()
            ->whereNotIn('language', $languages)
            ->delete();

        return redirect()
            ->route('training.index')
            ->with('success', 'Training updated successfully.');
    }


    public function destroy($id)
    {
        $training = Training::findOrFail($id);
        $training->translations()->delete(); // ab ye sahi column use karega
        $training->delete();

        return redirect()->back()->with('success', 'Translation removed.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function deleteTranslation(Request $request)
    {
        $translation = TrainingContentTranslation::findOrFail($request->id);
        $translation->delete();

        return response()->json(['success' => true, 'message' => 'Translation removed.']);
    }
}
