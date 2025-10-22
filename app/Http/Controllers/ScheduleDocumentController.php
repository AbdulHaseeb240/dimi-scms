<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Auth;
use App\Models\{ScheduleDocument, ScheduleDocumentTranslation};
use Yajra\DataTables\DataTables;
use App\Services\KpisApiService;
use Illuminate\Support\Str;

class ScheduleDocumentController extends Controller
{
    protected $kpisApiService;
    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = ScheduleDocument::with('creator', 'translations')
                ->when(session('active_role_id') != 1, function ($q) {
                    $q->where('created_by', auth()->user()->id);
                })
                ->get();
            return DataTables::of($query)
                ->addColumn('title', function ($data) {
                    return $data->translations
                        ->pluck('title')
                        ->implode(', ');
                })
                ->addColumn('file', function ($file) {
                    $filePath = asset($file->file); // full public path
                    return '<a href="' . $filePath . '" title="Download PDF" download>PDF</a>';
                })
                ->addColumn('language', function ($data) {
                    return $data->translations
                        ->pluck('language')
                        ->implode(', ');
                })
                ->addColumn('created_by', function ($data) {
                    return $data->created_by ? $data->creator->username : 'N/A';
                })
                ->addColumn('status', function ($data) {
                    $checked = $data->is_enable ? 'checked' : '';
                    $id = 'check_' . $data->id;
                    return '<div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                        <div class="switch-primary switch-unchecked-primary switch-border-primary swich-size2 my-3">
                            <input class="toggle" id="' . $id . '" ' . $checked . ' data-id="' . $data->id . '" type="checkbox">
                            <label class="text-dark" for="' . $id . '"></label>
                        </div>
                    </div>';
                })
                ->addColumn('action', function ($schedule_document) {
                    return '<a href="' . route('schedule-document.edit', $schedule_document->id) . '"  class="btn btn-light-success icon-btn b-r-4" style="margin:2px;">
                                <i class="ti ti-edit text-success"></i>
                            </a>
                            <form action="' . route('schedule-document.destroy', $schedule_document->id) . '"   method="POST" style="display:inline-block;" onsubmit="return confirm(\'Are you sure you want to delete this Schedule Document?\');">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-light-danger icon-btn b-r-4" style="margin:2px;">
                                    <i class="ti ti-trash text-danger"></i>
                                </button>
                            </form>';
                })


                ->rawColumns(['file', 'status', 'action'])
                ->make(true);
        }
        return view('admin.schedule-document.index');
    }

    public function create()
    {
        $response = $this->kpisApiService->getLanguages();
        return view('admin.schedule-document.create')->with('languages', $response['data']);
    }

    public function store(Request $request)
    {
        try {
            //code...

            // Validate the request
            $request->validate([
                'file' => 'nullable|file|mimes:pdf|max:2048', // only pdf allowed, max 2MB
                'is_enable' => 'nullable|boolean',
                'language' => 'required|array|min:1',
                'language.*' => 'required|string|max:5',
                'title' => 'required|array|min:1',
                'title.*' => 'required|string|max:255',
            ], [
                'file.required' => 'The file field is required.',
                'language.required' => 'At least one language is required.',
                'language.*.required' => 'Each language is required.',
                'language.*.string' => 'Each language must be a string.',

                'title.required' => 'At least one title is required.',
                'title.*.required' => 'Each title is required.',
                'title.*.string' => 'Each title must be a valid string.',
            ]);
            $destinationPath = public_path('schedule-document');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // Store uploaded file in public/images with original name + timestamp

            $fileName = Str::random(40) . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move($destinationPath, $fileName);


            // Create the parent record
            $data = new ScheduleDocument();
            $data->file = 'schedule-document/' . $fileName;
            $data->is_enable = $request->input('is_enable', 0);
            $data->created_by = Auth::id();
            $data->save();

            // Insert translations in child table
            foreach ($request->language as $k => $language) {
                ScheduleDocumentTranslation::create([
                    'schedule_document_id' => $data->id,
                    'language' => $language,
                    'title' => $request->title[$k],
                ]);
            }

            return redirect()->route('schedule-document.index')->with('success', 'Schedule Document created successfully.');
        } catch (\Throwable $e) {
            return redirect()->route('schedule-document.create')->with('error', $e->getMessage());
        }
    }

    public function update_status(Request $request)
    {
        $id = $request->input('id');
        $status = $request->input('status');

        // Example update
        $data = ScheduleDocument::find($id);
        if ($data) {
            $data->is_enable = $status;
            $data->save();

            return response()->json(['message' => 'Status updated successfully']);
        }

        return response()->json(['message' => 'Document not found'], 404);
    }

    public function edit(string $id, Request $request)
    {
        $documents = ScheduleDocument::with('translations')->find($id);
        // dd($documents);
        if (!$documents) {
            return redirect()->route('schedule-document.index')->with('error', 'Schedule Document record not found.');
        }
        $response = $this->kpisApiService->getLanguages();

        // Pass translation and documents to view
        return view('admin.schedule-document.edit', [
            'documents' => $documents,
            'languages' => $response['data'],
        ]);
    }
    public function update(Request $request, $id)
    {
        $data = ScheduleDocument::findOrFail($id);

        // Validate request
        $request->validate([
            'file' => 'nullable|file|mimes:pdf|max:2048', // only pdf, max 2MB
            'is_enable' => 'nullable|boolean',
            'language' => 'required|array|min:1',
            'language.*' => 'required|string|max:5',
            'title' => 'required|array|min:1',
            'title.*' => 'required|string|max:255',
        ]);

        $destinationPath = public_path('schedule-document');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // Handle file upload only if new file is uploaded
        if ($request->hasFile('file')) {
            // Delete old file
            if ($data->file && file_exists(public_path($data->file))) {
                @unlink(public_path($data->file));
            }

            // Generate encrypted/random filename
            $fileName = Str::random(40) . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move($destinationPath, $fileName);

            // Save relative path
            $data->file = 'schedule-document/' . $fileName;
        }

        // Update main record
        $data->is_enable = $request->input('is_enable', 0);
        $data->updated_by = Auth::id();
        $data->save();

        // Delete old translations
        $data->translations()->delete();

        // Insert updated translations
        foreach ($request->language as $k => $language) {
            ScheduleDocumentTranslation::create([
                'schedule_document_id' => $data->id,
                'language' => $language,
                'title' => $request->title[$k],
            ]);
        }

        return redirect()->route('schedule-document.index')
            ->with('success', 'Schedule Document updated successfully.');
    }


    public function show(string $id, Request $request)
    {
        $locale = session()->get('app_locale', 'ENG');
        $schedule_document = ScheduleDocument::with([
            'translations' => function ($query) use ($locale) {
                $query->where('language', $locale);
            }
        ])->where('is_enable', 1)->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.schedule-document.show', [
            'documents' => $schedule_document,
        ]);
    }
    public function destroy($id)
    {
        $data = ScheduleDocument::findOrFail($id);
        if ($data->file && File::exists(public_path('schedule-document/' . $data->file))) {
            File::delete(public_path('schedule-document/' . $data->file));
        }
        $data->translations()->delete();
        $data->delete();

        return redirect()->back()->with('success', 'Schedule Document removed.');
    }

    public function deleteTranslation(Request $request)
    {
        $translation = ScheduleDocumentTranslation::findOrFail($request->id);
        $translation->delete();

        return response()->json(['success' => true, 'message' => 'Translation removed.']);
    }
}