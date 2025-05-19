@extends('layout.master')

@section('title', 'Training Form')
@section('heading', 'Training Edit')
@section('css')
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            @include('partials.breadcrumb')
            <!-- Breadcrumb end -->

            <!-- Data Table start -->
            <div class="row">
                <!-- Default Datatable start -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="form" method="POST" action="{{ route('training.update', $training->id) }}"
                                class="needs-validation">
                                @csrf
                                @method('PATCH')

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="title">Title:</label>
                                        <input type="text" class="form-control" name="title" id="title"
                                            value="{{ $training->title }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="link">link:</label>
                                        <input type="text" class="form-control" name="link" id="link"
                                            value="{{ $training->link }}">
                                    </div>
                                    <div class="col-sm-6 col-xxl-4">
                                        <div class="card equal-card">
                                            <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                                <div class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                                    <input class="toggle" id="status" name="status"
                                                        value="{{ $training->status }}" {{ $training->status == 1 ? 'checked' : '' }} type="checkbox">
                                                    <label class="text-dark" for="status">Status</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center mt-3">
                                        <button class="btn btn-light-primary b-r-22" type="submit">Update <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
                                    </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection




@section('script')

@endsection