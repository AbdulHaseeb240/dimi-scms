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

class TrainingController extends Controller
{


    public function __construct()
    {
        $this->middleware('permission:training-create', ['only' => ['user_form', 'save_user']]);

        // Permissions for 'training-list', 'training-create', 'training-edit', and 'training-delete'
        $this->middleware('permission:training-list|training-create|training-edit|training-delete', ['only' => ['index', 'store']]);

        // Specific permission for 'training-create'
        $this->middleware('permission:training-create', ['only' => ['create', 'store']]);

        $this->middleware('permission:training-store', ['only' => ['store']]);

        // Specific permission for 'training-edit'
        $this->middleware('permission:training-edit', ['only' => ['edit', 'update']]);

        $this->middleware('permission:training-show', ['only' => ['show']]);

        $this->middleware('permission:update-status', ['only' => ['update']]);

        // Specific permission for 'training-delete'
        $this->middleware('permission:training-language-destroy', ['only' => ['deleteTranslation']]);
        $this->middleware('permission:training-destroy', ['only' => ['destroy']]);
    }
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        if ($request->ajax()) {
            $query = Training::with('creator', 'translations')
                ->select('id', 'link', 'is_enable as status', 'created_date', 'created_by', 'modify_date', 'modify_by');

            return DataTables::of($query)
                ->addColumn('title_en', function ($training) {
                    $enTranslation = $training->translations->firstWhere('language', 'en');
                    return $enTranslation ? $enTranslation->title : '-';
                })
                ->addColumn('title_ur', function ($training) {
                    $urTranslation = $training->translations->firstWhere('language', 'ur');
                    return $urTranslation ? $urTranslation->title : '-';
                })
                ->addColumn('created_by', function ($training) {
                    return $training->creator ? $training->creator->username : 'N/A';
                })
                ->addColumn('status', function ($training) {
                    $checked = $training->status ? 'checked' : '';
                    $id = 'check_' . $training->id;
                    return '<div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                        <div class="switch-primary switch-unchecked-primary switch-border-primary swich-size2 my-3">
                            <input class="toggle" id="' . $id . '" ' . $checked . ' data-id="' . $training->id . '" type="checkbox">
                            <label class="text-dark" for="' . $id . '"></label>
                        </div>
                    </div>';
                })
                ->addColumn('action', function ($training) {
                    return '<a href="' . route('training.edit', $training->id) . '" class="btn btn-light-success icon-btn b-r-4" style="margin:2px;">
                                <i class="ti ti-edit text-success"></i>
                            </a>
                            <form action="' . route('training.destroy', $training->id) . '" method="POST" style="display:inline-block;" onsubmit="return confirm(\'Are you sure you want to delete this training?\');">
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
        return view('admin.training.create');
    }

    public function store(Request $request)
    {
        // First create the parent record (link, status, etc)
        $training = new Training();
        $training->link = $request->link;
        $training->is_enable = $request->input('is_enable', 0);
        $training->created_date = now();
        $training->created_by = Auth::id();
        $training->save();

        // Then insert translations in child table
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
        $locale = session()->get('app_locale'); // ex: 'ur' or 'en'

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

        // Get language from query param, or fallback to 'en'
        $language = $request->query('lang', 'en');

        // Find translation for requested language
        $translation = $training->translations->firstWhere('language', $language);

     
        // Pass translation and training to view
        return view('admin.training.edit', [
            'training' => $training,
            'translation' => $translation,
            'language' => $language,
        ]);
    }

    public function update(Request $request, $id)
    {
        // 1️⃣ Validation – same flat structure jis tarah form bhej raha hai
        $request->validate([
            'language' => 'required|array',
            'language.*' => 'required|string',
            'title' => 'required|array',
            'title.*' => 'required|string|max:255',
            'link' => 'nullable|url|max:255',
            'is_enable' => 'required|in:0,1',
        ]);

        // 2️⃣ Parent record update
        $training = Training::with('translations')->findOrFail($id);
        $training->link = $request->link;               // single link for all
        $training->is_enable = $request->is_enable;
        $training->modify_date = now();
        $training->modify_by = auth()->id();
        $training->save();

        // 3️⃣ Loop through language/title arrays
        $languages = $request->language;   // ['en', 'ur', ...]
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
