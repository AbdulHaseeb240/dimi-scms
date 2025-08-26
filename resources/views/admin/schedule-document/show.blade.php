<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Schedule Documents</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .doc-thumb {
            height: 150px;
            object-fit: cover;
            width: 100%;
            background: #f8f9fa;
        }

        .file-icon {
            font-size: 48px;
            color: #6c757d;
            line-height: 150px;
            text-align: center;
            display: block;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="m-0">Schedule Documents</h4>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($documents->isEmpty())
            <div class="alert alert-info text-center">No documents found. Upload one to get started.</div>
        @else
            <div class="row g-3">
                @foreach($documents as $doc)
                    @php
                        $fileUrl = asset($doc->file);
                        $ext = strtolower(pathinfo($doc->file, PATHINFO_EXTENSION));
                    @endphp

                    @if($ext === 'pdf')
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card h-100">
                                <div class="doc-thumb d-flex align-items-center justify-content-center">
                                    <div class="file-icon">📄 PDF</div>
                                </div>

                                <div class="card-body">
                                    <h6 class="card-title mb-2">{{ \Illuminate\Support\Str::limit($doc->title, 50) }}</h6>
                                    <small class="text-muted">
                                        {{ $doc->created_at ? $doc->created_at->format('d M, Y') : '-' }}
                                    </small>
                                </div>

                                <div class="card-footer bg-white border-0 d-flex gap-2">
                                    {{-- Open in Browser --}}
                                    <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-outline-success w-50">
                                        View
                                    </a>

                                    {{-- Direct Download --}}
                                    <a href="{{ $fileUrl }}" download class="btn btn-sm btn-outline-primary w-50">
                                        Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                @endforeach
            </div>

            @if(method_exists($documents, 'links'))
                <div class="mt-3">{{ $documents->links() }}</div>
            @endif
        @endif

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>