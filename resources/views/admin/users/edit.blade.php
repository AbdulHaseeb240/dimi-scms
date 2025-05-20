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
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label" for="username">Username</label><br>
                                        <label class="form-label" for="username">{{ $data['user']->username }}</label>
                                    </div>
                                </div>
                                <div class="row">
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
                                        <select name="role" class="select-basic-multiple-four w-100 select_primary">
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
                                    
                                    <div class="col-md-4">
                                        <label class="form-label" for="role_selection">Selection:</label>
                                        <select name="role_selection" id="role_selection" class="form-select"
                                            onchange="toggleDropdowns()">
                                            <option value="">Select Role</option>
                                            @if (isset($data['selections']) && is_array($data['selections']))
                                                @foreach ($data['selections'] as $selection)
                                                    <option value="{{ $selection }}"
                                                        {{ old('role_selection') == $selection ? 'selected' : '' }}>
                                                        {{ $selection }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <span class="text-danger error-message" id="role_selection_error"></span>
                                        @error('role_selection')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="row g-3 second-row">
                                    <div class="col-md-3">
                                        <label for="pms_country_id" class="form-label">Country:</label>
                                        <select name="pms_country_id" id="pms_country_id" class="form-select"
                                            required  onchange="loadClients()">
                                            <option value="">Select Country</option>
                                        
                                            @if (isset($data['countries']['data']['data']) && is_array($data['countries']['data']['data']))
                                                @foreach ($data['countries']['data']['data'] as $country)
                                                    <option value="{{ $country['id'] }}">{{ $country['name'] }} </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="client_id" class="form-label">Client:</label>
                                        <select name="client_id" id="client_id" class="form-select"
                                            onchange="loadHierarchyLevels()">
                                            <option value="">Select Client</option>
                                        </select>
                                        <span class="text-danger error-message" id="client_id_error"></span>
                                        @error('client_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-3" id="department_container">
                                        <label for="department_id" class="form-label">Department:</label>
                                        <select name="department_id" id="department_id" class="form-select"
                                            onchange="clearSearchResults()">
                                            <option value="">Select Department</option>
                                        </select>
                                        <span class="text-danger error-message" id="department_id_error"></span>
                                        @error('department_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-3" id="level_container">
                                        <label class="form-label" for="level">Level:</label>
                                        <select name="hl_id" id="level" class="form-select"
                                            onchange="loadDependentHierarchies()">
                                            <option value="">Select Level</option>
                                        </select>
                                        <span class="text-danger error-message" id="level_error"></span>
                                        @error('level')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>


                                    <div class="row g-3" id="hierarchyRow">
                                        <!-- Dynamic hierarchy dropdowns will be added here -->
                                    </div>
                                </div>


                                @can('user-update')
                                    <div class="col-12">
                                        <button class="btn btn-light-primary b-r-22" type="submit">Update <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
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
    <script src="{{asset('js/users/edit.js')}}"></script>


@endsection