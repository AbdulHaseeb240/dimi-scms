@extends('layout.master')

@section('title', 'User Profile')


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
            @elseif(session()->has('warning'))
                <div id="flashmessage" class="alert alert-dark dark alert-dismissible fade show" role="alert">
                    <strong>{{ session()->get('warning') }}</strong>
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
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
                                    <form id="form" method="post" action="/add_profile" class="needs-validation" enctype="multipart/form-data"> <!-- novalidate="" -->
                                        @csrf
                                        <input class="form-control" id="id" name="id" type="hidden" value="{{ ($user) ? $user->id : null }}">
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="col-form-label pt-0" for="name">نام</label>
                                                <input class="form-control" id="name" name="name" type="text" value="{{ ($user) ? $user->name : null }}" aria-describedby="nameHelp" placeholder="نام کا اندراج فرمائیں" data-bs-original-title="" title="" required="">
                                                @if ($errors->has('name'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('name') }}
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3">
                                                <label class="col-form-label pt-0" for="father_name">والد کا نام</label>
                                                <input class="form-control" id="father_name" name="father_name" value="{{ ($user) ? $user->father_name : null }}" type="text" aria-describedby="fatherNameHelp" placeholder="والد کا نام" data-bs-original-title="" title="" required="">
                                                @if ($errors->has('father_name'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('father_name') }}
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label" for="is_ajeer">نوعیت</label>
                                                <select class="form-select" id="is_ajeer" name="is_ajeer" required="">
                                                    <option selected="" disabled="" value="">یوزر کی نوعیت منتخب فرمائیں</option>
                                                    <option value="0" {{ ($user && $user->is_ajeer == 0) ? 'selected' : '' }}>غیر اجیر</option>
                                                    <option value="1" {{ ($user && $user->is_ajeer == 1) ? 'selected' : '' }}>اجیر</option>
                                                </select>
                                                @if ($errors->has('is_ajeer'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('is_ajeer') }}
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 ajc_div visually-hidden">
                                                <label class="col-form-label pt-0" for="ajeer_code">اجیر کوڈ</label>
                                                <input class="form-control" id="ajeer_code" name="ajeer_code" value="{{ ($user) ? $user->ajeer_code : null }}" type="number" aria-describedby="ajeerCodeHelp" placeholder="اجیر کوڈ" data-bs-original-title="" title="">
                                                @if ($errors->has('ajeer_code'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('ajeer_code') }}
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label" for="mobile_no">موبائل نمبر</label>
                                                <input class="form-control" id="mobile_no" name="mobile_no" value="{{ ($user) ? $user->mobile_no : null }}" type="number" placeholder="موبائل نمبر" required="" data-bs-original-title="" title="">
                                                @if ($errors->has('mobile_no'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('mobile_no') }}
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label" for="whatsapp_no">واٹس ایپ</label>
                                                <input class="form-control" id="whatsapp_no" name="whatsapp_no" value="{{ ($user) ? $user->whatsapp_no : null }}" type="number" placeholder="واٹس ایپ" required="" data-bs-original-title="" title="">
                                                @if ($errors->has('whatsapp_no'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('whatsapp_no') }}
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label" for="residential_address">رہائشی ایڈریس</label>
                                                <input class="form-control" id="residential_address" value="{{ ($user) ? $user->residential_address : null }}" name="residential_address" type="text" placeholder="رہائشی ایڈریس" required="" data-bs-original-title="" title="">
                                                @if ($errors->has('residential_address'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('residential_address') }}
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label" for="address">ایڈریس</label>
                                                <input class="form-control" id="address" name="address" value="{{ ($user) ? $user->address : null }}" type="text" placeholder="ایڈریس" required="" data-bs-original-title="" title="">
                                                @if ($errors->has('address'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('address') }}
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label" for="cnic_no">آئی ڈی کارڈ</label>
                                                <input type="number" class="form-control" id="cnic_no" name="cnic_no" value="{{ ($user) ? $user->cnic_no : null }}" min="1000000000000" max="9999999999999" required="" data-bs-original-title="" title="">
                                                @if ($errors->has('cnic_no'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('cnic_no') }}
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label" for="profile_pic">تصویر</label>
                                                <input class="form-control" id="profile_pic" value="{{ ($user) ? $user->profile_pic : null }}" name="profile_pic" type="file" accept="image/*" placeholder="تصویر" data-bs-original-title="" title="">
                                                @if($user && $user->profile_pic)<img style="width: 200px;" src="{{ URL::asset('storage/profile_pic/'.$user->profile_pic) }}" alt="No Image to Display">@endif
                                                @if ($errors->has('profile_pic'))
                                                    <span class="help-block text-danger">
                                                    {{ $errors->first('profile_pic') }}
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
