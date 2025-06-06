@extends('layout.master')

@section('title', 'Training')
@section('heading', 'Training')
@section('css')
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            @include('partials.breadcrumb')
            <!-- Breadcrumb end -->
            <div class="row">
                @foreach ($trainings as $data)
                    @php
                        preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11}).*/', $data->link, $matches);
                        $videoId = $matches[1] ?? null;

                        // Get first translation or null if not exists
                        $translation = $data->translations->first();
                    @endphp

                    @if ($videoId && $translation)
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    @php
                                        $maxLength = 22; // jitni length tak text dikhana hai
                                        $title = $translation->title;
                                        $shortTitle = \Illuminate\Support\Str::limit($title, $maxLength);
                                        $isTruncated = strlen($title) > $maxLength;
                                    @endphp

                                    <h5>
                                        {{ $shortTitle }}
                                        @if ($isTruncated)
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#viewTitleModal{{ $translation->id }}">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        @endif
                                    </h5>
                                    <!-- Modal -->
                                    <div class="modal fade" id="viewTitleModal{{ $translation->id }}" tabindex="-1"
                                        aria-labelledby="viewTitleModalLabel{{ $translation->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="viewTitleModalLabel{{ $translation->id }}">Full
                                                        Title</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    {{ $title }}
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="ratio" style="--bs-aspect-ratio: 50%;">
                                        <iframe class="w-100 h-100" src="https://www.youtube.com/embed/{{ $videoId }}"
                                            title="YouTube video player"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <p>Invalid YouTube link or missing translation</p>
                    @endif
                @endforeach

            </div>
        </div>
    </main>
@endsection

@section('script')
@endsection