@extends('layout.master')

@section('title', 'Schedule Documents')
@section('heading', 'Schedule Documents')

@section('css')
<style>
    :root {
        --primary-color: #6c757d;
        --secondary-color: #495057;
        --accent-color: #adb5bd;
        --light-bg: #f8f9fa;
        --dark-text: #212529;
        --light-text: #6c757d;
        --card-shadow: 0 10px 20px rgba(108, 117, 125, 0.15);
        --hover-shadow: 0 15px 30px rgba(108, 117, 125, 0.25);
    }
    
    .document-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        border: none;
    }
    
    .document-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--hover-shadow);
    }
    
    .doc-thumb {
        height: 180px;
        background: linear-gradient(120deg, #e9ecef, #dee2e6);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    
    .doc-thumb::before {
        content: "";
        position: absolute;
        width: 150%;
        height: 40px;
        background: rgba(255,255,255,0.3);
        transform: rotate(-45deg);
        top: 30%;
    }
    
    .file-icon {
        font-size: 60px;
        color: var(--primary-color);
        z-index: 1;
    }
    
    .card-body {
        padding: 20px;
    }
    
    .card-title {
        font-weight: 600;
        color: var(--dark-text);
        margin-bottom: 12px;
        font-size: 1.1rem;
        min-height: 60px;
    }
    
    .document-meta {
        display: flex;
        justify-content: space-between;
        color: var(--light-text);
        font-size: 0.85rem;
        border-top: 1px solid #eee;
        padding-top: 15px;
        margin-top: 15px;
    }
    
    .action-buttons {
        display: flex;
        gap: 10px;
        padding: 0 15px 20px;
    }
    
    .btn-document {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .empty-state {
        background: white;
        border-radius: 15px;
        padding: 50px 30px;
        text-align: center;
        box-shadow: var(--card-shadow);
        margin: 30px 0;
    }
    
    .empty-state i {
        font-size: 4rem;
        color: #ced4da;
        margin-bottom: 20px;
    }
    
    .empty-state h3 {
        color: var(--dark-text);
        margin-bottom: 15px;
    }
    
    .empty-state p {
        color: var(--light-text);
        max-width: 500px;
        margin: 0 auto 25px;
    }
    
    /* Custom pagination styling */
    .custom-pagination {
        display: flex;
        justify-content: center;
        margin-top: 30px;
        margin-bottom: 30px;
    }
    
    .custom-pagination .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .custom-pagination .pagination .page-item {
        margin: 0;
    }
    
    .custom-pagination .pagination .page-item .page-link {
        display: block;
        padding: 10px 15px;
        text-decoration: none;
        color: var(--primary-color);
        background: white;
        border: 1px solid #e9ecef;
        border-left: none;
        transition: all 0.2s ease;
    }
    
    .custom-pagination .pagination .page-item:first-child .page-link {
        border-left: 1px solid #e9ecef;
        border-top-left-radius: 8px;
        border-bottom-left-radius: 8px;
    }
    
    .custom-pagination .pagination .page-item:last-child .page-link {
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
    }
    
    .custom-pagination .pagination .page-item.active .page-link {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
    
    .custom-pagination .pagination .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
        border-color: #dee2e6;
    }
    
    .custom-pagination .pagination .page-item .page-link:hover {
        background: #e9ecef;
        color: var(--secondary-color);
    }
    
    .custom-pagination .pagination .page-item.active .page-link:hover {
        background: var(--primary-color);
        color: white;
    }
    
    .custom-pagination .pagination .page-item.disabled .page-link:hover {
        background-color: #fff;
        color: #6c757d;
    }
    
    @media (max-width: 768px) {
        .doc-thumb {
            height: 150px;
        }
        
        /* Responsive pagination */
        .custom-pagination .pagination {
            flex-wrap: wrap;
        }
        
        .custom-pagination .pagination .page-item .page-link {
            padding: 8px 12px;
            font-size: 0.9rem;
        }
    }
</style>
@endsection

@section('main-content')
<main>
    <div class="container-fluid">
        <!-- Breadcrumb and Button Row -->
        <div class="row align-items-center mb-3 breadcrumb-button-row">
            <div class="col-12 col-md-auto">
                @include('partials.breadcrumb')
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                     <!-- Documents Section -->
                    @if($documents->isEmpty())
                        <div class="empty-state">
                            <i class="fas fa-file-alt"></i>
                            <h3>No Documents Found</h3>
                            <p>There are no schedule documents available at the moment.</p>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($documents as $doc)
                                @if ($doc->is_enable == 1)
                                    @php
                                        $fileUrl = asset($doc->file);
                                        $ext = strtolower(pathinfo($doc->file, PATHINFO_EXTENSION));
                                        
                                        $title = 'Untitled Document';
                                        if ($doc->translations->isNotEmpty()) {
                                            $title = $doc->translations->first()->title;
                                        }
                                    @endphp

                                    @if($ext === 'pdf')
                                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                            <div class="document-card">
                                                <div class="doc-thumb">
                                                    <div class="file-icon">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </div>
                                                </div>

                                                <div class="card-body">
                                                    <h6 class="card-title">{{ \Illuminate\Support\Str::limit($title, 50) }}</h6>
                                                    <div class="document-meta">
                                                        <span><i class="far fa-calendar me-1"></i> {{ $doc->created_at ? $doc->created_at->format('d M, Y') : '-' }}</span>
                                                        <span><i class="far fa-file-pdf me-1"></i> PDF</span>
                                                    </div>
                                                </div>

                                                <div class="action-buttons">
                                                    <a href="{{ $fileUrl }}" target="_blank" class="btn btn-outline-primary btn-document">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <a href="{{ $fileUrl }}" download class="btn btn-outline-success btn-document">
                                                        <i class="fas fa-download"></i> Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            @endforeach
                        </div>

                        <!-- Custom Pagination -->
                        @if($documents->hasPages())
                            <div class="custom-pagination">
                                <ul class="pagination">
                                    {{-- Previous Page Link --}}
                                    @if ($documents->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">&laquo; Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $documents->previousPageUrl() }}" rel="prev">&laquo; Previous</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @for ($i = 1; $i <= $documents->lastPage(); $i++)
                                        @if ($i == $documents->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">{{ $i }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $documents->url($i) }}">{{ $i }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if ($documents->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $documents->nextPageUrl() }}" rel="next">Next &raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">Next &raquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</main>
@endsection