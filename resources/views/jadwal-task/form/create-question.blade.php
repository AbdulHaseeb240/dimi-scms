@extends('layout.master')

@section('title', 'Question Entry Form')
@section('heading', 'Question Entry Form')
@section('css')
    
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            @include('partials.breadcrumb')
            <!-- Breadcrumb end -->

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('question.index') }}" class="btn btn-outline-primary btn-sm b-r-22">List View</a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <form method="POST" action="{{ route('question.store') }}" class="app-form rounded-control row g-3 needs-validation" novalidate>
                            @csrf
                            <div class="col-md-12">
                                <label class="form-label">Question</label>
                                <input class="form-control" id="validationCustom01" name="question" required type="text" value="{{ old('question') }}" placeholder="Question">
                                <div class="invalid-feedback">Please enter the question.</div>
                            </div>
                            <div class="col-12 d-flex justify-content-center">
                                <button class="btn btn-light-primary b-r-22" type="submit">Save <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
