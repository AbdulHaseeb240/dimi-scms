@extends('layout.master')

@section('title', 'Users List')
@section('heading', 'User Edit')
@section('css')
    <link href="{{asset('assets/vendor/select/select2.min.css')}}" rel="stylesheet" type="text/css">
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
                            <form id="userEditForm" method="POST" action="{{ route('users.update', $data['user']->id) }}"
                                class="app-form rounded-control row g-3 needs-validation" enctype="multipart/form-data"
                                novalidate>
                                @csrf
                                @method('PATCH')
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label" for="username">Username</label><br>
                                        <input class="form-control" value="{{ $data['user']->username }}"
                                            placeholder="Account Title" required readonly disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="col-form-label pt-0" for="account_title">Account Title</label>
                                        <input class="form-control" id="account_title" name="account_title" type="text"
                                            value="{{ $data['user']->account_title }}" aria-describedby="account_titleHelp"
                                            placeholder="Account Title" required="">
                                        <div class="valid-feedback">
                                            Looks good!
                                        </div>
                                        <div class="invalid-feedback">
                                            Please Enter a Title.
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="Add Permission">Add Permission</label><br>
                                        <input type="button" class="btn btn-light-primary b-r-22" id="cloneDiv"
                                            value="Add Permission">
                                    </div>
                                </div>
                                <div id="clonedData"></div>

                                @can('user-update')
                                    <div class="col-12">
                                        <button class="btn btn-light-primary b-r-22" type="submit">Update <i
                                                class="ti ti-chevrons-right animate__animated animate__fadeOutRight animate__infinite animate__fast"></i></button>
                                    </div>
                                @endcan
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <!-- select2 -->
    <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>
    <script src="{{asset('assets/js/select.js')}}"></script>
    <!-- js -->
    <script src="{{asset('assets/js/formvalidation.js')}}"></script>
    <script src="{{asset('js/users/edit.js')}}"></script>
@endsection