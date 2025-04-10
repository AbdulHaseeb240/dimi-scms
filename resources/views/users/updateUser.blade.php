@extends('layout.master')

@section('title', 'Cuba - Dashboard')


@section('main-content')
    <div class="container-fluid">
        <div class="row">
            @if(session()->has('success'))
                <div class="alert alert-success" id="flashmessage">
                    {{ session()->get('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @elseif(session()->has('fail'))
                <div class="alert alert-danger" id="flashmessage">
                    {{ session()->get('fail') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <div class="col-sm-12 col-xl-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>@yield('breadcrum-child')</h5>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <form id="form" method="post" action="/update_user" class="needs-validation" enctype="multipart/form-data"> <!-- novalidate="" -->
                                        @csrf
                                        <input class="form-control" id="id" name="id" type="hidden" value="{{ ($user) ? $user->id : null }}">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="col-form-label pt-0" for="account_title">اکاؤنٹ ٹائٹل</label>
                                                <input class="form-control" id="account_title" name="account_title" type="text" value="{{ $user->account_title }}" aria-describedby="account_titleHelp" placeholder="اکاؤنٹ ٹائٹل کا اندراج فرمائیں" required="">
                                                @if ($errors->has('account_title'))
                                                    <span class="help-block text-danger">
                                                        {{ $errors->first('account_title') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="username">یوزرنیم</label>
                                                <div class="input-group"><span class="input-group-text" id="inputGroupPrepend">@</span>
                                                    <input class="form-control" id="username" name="username" type="text" placeholder="یوزرنیم کا اندراج فرمائیں" value="{{ $user->username }}" aria-describedby="inputGroupPrepend" required="" data-bs-original-title="" title="" readonly>
                                                    <div class="invalid-feedback">Please choose a username.</div>
                                                    @if ($errors->has('username'))
                                                        <span class="help-block text-danger">
                                                        {{ $errors->first('username') }}
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="col-form-label pt-0" for="password">پاسورڈ</label>
                                                <input class="form-control" id="password" name="password" value="" type="password" aria-describedby="passwordHelp" placeholder="پاسورڈ کا اندراج فرمائیں" data-bs-original-title="" title="" >
                                                @if ($errors->has('password'))
                                                    <span class="help-block text-danger">
                                                        {{ $errors->first('password') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        {{-- <div class="loader-box visually-hidden" style="position: fixed;background: #00000099;width: 100%;height: 100%;top: 0;left: 0;z-index: 9999;">
                                            <div class="loader-2"></div>
                                        </div> --}}
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label" for="role">نوعیت</label>
                                                <select class="form-select" id="role" name="role" required="">
                                                    <option selected="" disabled="" value="">یوزر کا رول منتخب فرمائیں</option>
                                                    <option value="{{ROLE_PROVINCE}}" {{ ($user && $user->role == ROLE_PROVINCE) ? 'selected' : '' }}>{{ROLE_TITLES[ROLE_PROVINCE]}}</option>
                                                    <option value="{{ROLE_DIVISION}}" {{ ($user && $user->role == ROLE_DIVISION) ? 'selected' : '' }}>{{ROLE_TITLES[ROLE_DIVISION]}}</option>
                                                    <option value="{{ROLE_CITY}}" {{ ($user && $user->role == ROLE_CITY) ? 'selected' : '' }}>{{ROLE_TITLES[ROLE_CITY]}}</option>
                                                    <option value="{{ROLE_ENTRY}}" {{ ($user && $user->role == ROLE_ENTRY) ? 'selected' : '' }}>{{ROLE_TITLES[ROLE_ENTRY]}}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 province_div">
                                                <label class="form-label" for="province_id">صوبہ</label>
                                                <select class="form-select" id="province_id" name="province_id" required="">
                                                    <option selected="" disabled="" value="">صوبہ منتخب فرمائیں</option>
                                                    @foreach($province_list as $id => $title)
                                                    <option value="{{$id}}" {{ ($user && $user->province_id == $id) ? 'selected' : '' }}>{{$title}}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('province_id'))
                                                    <span class="help-block text-danger">
                                                        {{ $errors->first('province_id') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-4 division_div">
                                                <label class="form-label" for="division_id">ڈویژن</label>
                                                <select class="form-select" id="division_id" name="division_id">
                                                    <option disabled="" selected="" value="">ڈویژن منتخب فرمائیں</option>
                                                </select>
                                                @if ($errors->has('division_id'))
                                                    <span class="help-block text-danger">
                                                        {{ $errors->first('division_id') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-4 district_div">
                                                <label class="form-label" for="district_id">ڈسٹرکٹ</label>
                                                <select class="form-select" id="district_id" name="district_id">
                                                    <option disabled="" selected="" value="">ڈسٹرکٹ منتخب فرمائیں</option>
                                                </select>
                                                @if ($errors->has('district_id'))
                                                    <span class="help-block text-danger">
                                                        {{ $errors->first('district_id') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-4 tehsil_div">
                                                <label class="form-label" for="tehsil_id">تحصیل</label>
                                                <select class="form-select" id="tehsil_id" name="tehsil_id">
                                                    <option disabled="" selected="" value="">تحصیل منتخب فرمائیں</option>
                                                </select>
                                                @if ($errors->has('tehsil_id'))
                                                    <span class="help-block text-danger">
                                                        {{ $errors->first('tehsil_id') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-4 city_div">
                                                <label class="form-label" for="city_id">شہر</label>
                                                <select class="form-select" id="city_id" name="city_id">
                                                    <option disabled="" selected="" value="">شہر منتخب فرمائیں</option>
                                                </select>
                                                @if ($errors->has('city_id'))
                                                    <span class="help-block text-danger">
                                                        {{ $errors->first('city_id') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="card-footer text-center">
                                            <button class="btn btn-primary" type="submit" data-bs-original-title="" title="">Submit form</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
