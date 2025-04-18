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
                @foreach ($training as $data)
                            @php
                                preg_match("/(?:v=|\/)([0-9A-Za-z_-]{11}).*/", $data->link, $matches);
                                $videoId = $matches[1] ?? null;
                            @endphp

                            @if ($videoId)
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>{{$data->title}}</h5>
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
                                <p>Invalid YouTube link</p>
                            @endif
                @endforeach
            </div>
        </div>
    </main>
@endsection

@section('script')
@endsection