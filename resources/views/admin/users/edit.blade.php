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
                            <form id="form" method="POST" action="{{ route('users.update', $data['user']->id) }}"
                                class="app-form rounded-control row g-3 needs-validation" enctype="multipart/form-data"
                                novalidate>
                                @csrf
                                @method('PATCH')
                                <div class="col-md-12">
                                    <label class="form-label" for="username">Username</label><br>
                                    <label class="form-label" for="username">{{ $data['user']->username }}</label>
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
                                    <label class="form-label" for="role">Role</label>
                                    <select name="role[]" multiple="multiple"
                                        class="select-basic-multiple-four w-100 select_primary">
                                        @foreach($data['roles'] as $key => $val)
                                            <option value="{{ $key }}" {{ $data['user']->roles->contains($key) ? 'selected' : '' }}>
                                                {{ $val }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                    <div class="invalid-feedback">
                                        Please select a valid state.
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="pms_country_id" class="form-label">Country:</label>
                                    <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons"
                                        required>
                                        <option value="">Select Country</option>
                                      
                                        @if (isset($data['countries']['data']['data']) && is_array($data['countries']['data']['data']))
                                            @foreach ($data['countries']['data']['data'] as $country)
                                            @php
                                                print_r($country);
                                            @endphp
                                                <option value="{{ $country->id }}">{{ $country->name }} </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="client_id" class="form-label">Client:</label>
                                    <select name="client_id" id="client_id" class="form-select select2-icons" required>
                                        <option value="">Select Client</option>
                                    </select>
                                </div>

                                <div class="col-md-3" id="department_container">
                                    <label for="department_id" class="form-label">Department:</label>
                                    <select name="department_id" id="department_id" class="form-select select2-icons"
                                        required>
                                        <option value="">Select Department</option>
                                    </select>
                                </div>



                                <!-- <div class="col-md-4 province_div">
                                        <label class="form-label" for="province_id">Province</label>
                                        <select class="form-select" id="province_id" name="province_id">
                                            <option selected="" disabled="" value="">-- Select One --</option>
                                        </select>
                                        <div class="valid-feedback">
                                            Looks good!
                                        </div>
                                        <div class="invalid-feedback">
                                            Please select a valid state.
                                        </div>
                                    </div>
                                    <div class="col-md-4 division_div">
                                        <label class="form-label" for="division_id">Division</label>
                                        <select class="form-select" id="division_id" name="division_id">
                                            <option selected="" disabled="" value="">-- Select One --</option>
                                        </select>
                                        <div class="valid-feedback">
                                            Looks good!
                                        </div>
                                        <div class="invalid-feedback">
                                            Please select a valid state.
                                        </div>
                                    </div>
                                    <div class="col-md-4 district_div">
                                        <label class="form-label" for="district_id">District</label>
                                        <select class="form-select" id="district_id" name="district_id">
                                            <option selected="" disabled="" value="">-- Select One --</option>
                                        </select>
                                        <div class="valid-feedback">
                                            Looks good!
                                        </div>
                                        <div class="invalid-feedback">
                                            Please select a valid state.
                                        </div>
                                    </div>
                                    <div class="col-md-4 tehsil_div">
                                        <label class="form-label" for="tehsil_id">Tehsil</label>
                                        <select class="form-select" id="tehsil_id" name="tehsil_id">
                                            <option selected="" disabled="" value="">-- Select One --</option>
                                        </select>
                                        <div class="valid-feedback">
                                            Looks good!
                                        </div>
                                        <div class="invalid-feedback">
                                            Please select a valid state.
                                        </div>
                                    </div>
                                    <div class="col-md-4 city_div">
                                        <label class="form-label" for="city_id">city</label>
                                        <select class="form-select" id="city_id" name="city_id">
                                            <option selected="" disabled="" value="">-- Select One --</option>
                                        </select>
                                        <div class="valid-feedback">
                                            Looks good!
                                        </div>
                                        <div class="invalid-feedback">
                                            Please select a valid state.
                                        </div>
                                    </div> -->
                                @can('user-update')
                                    <div class="col-12">
                                        <button class="btn btn-primary b-r-22" type="submit">Update form</button>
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

    <!--js-->
    <script src="{{asset('assets/js/formvalidation.js')}}"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>


@endsection