@extends('layout.master')

@section('title', 'Cuba - Dashboard')


@section('main-content')
    <div class="container-fluid">
        <div class="row">
            @if(count($users) > 0)
                @foreach ($users as $user)
                    <div class="col-md-6 col-lg-6 col-xl-4 box-col-6">
                        <div class="card custom-card p-0">
                            <div class="card-header"><img class="img-fluid" src="{{ URL::asset('theme/images/fm_karachi.jpg') }}" alt=""></div>
                            <?php
                                $user->profile_pic = ($user->profile_pic) ?: 'default.jpg';
                            ?>
                            <div class="card-profile"><img class="rounded-circle" src="{{ URL::asset('storage/profile_pic/'.$user->profile_pic) }}" alt=""></div>
                            <div class="text-center profile-details">
                                <h5>{{$user->account_title}}</h5>
                                <h6>{{$user->father_name ? 'S/O '.$user->father_name : '-'}}</h6>
                                <a href="add-user/{{$user->id}}"><i class="fa fa-pencil-square-o" aria-hidden="true">Edit Profile</i></a>
                            </div>
                            <div class="card-footer row">
                                <div class="col-3">
                                    <h6>اجیر/غیر اجیر</h6>
                                    <h5><span class="counter">{{$user->is_ajeer == 1 ? 'Employee' : 'Not-Employee' }}</span></h5>
                                </div>
                                <div class="col-3">
                                    <h6>اجیر کوڈ</h6>
                                    <h5><span class="counter">{{$user->ajeer_code}}</span></h5>
                                </div>
                                <div class="col-3">
                                    <h6>موبائل نمبر</h6>
                                    <h6><span class="counter">{{$user->mobile_no}}</span></h6>
                                </div>
                                <div class="col-3">
                                    <h6>واٹس ایپ</h6>
                                    <h6><span class="counter">{{$user->whatsapp_no }}</span></h6>
                                </div>
                            </div>
                            <div class="card-footer row">
                                <div class="col-4">
                                    <h6>رہائشی ایڈریس</h6>
                                    <h6><span class="counter">{{$user->residential_address }}</span></h6>
                                </div>
                                <div class="col-4">
                                    <h6>ایڈریس</h6>
                                    <h6><span class="counter">{{$user->address}}</span></h6>
                                </div>
                                <div class="col-4">
                                    <h6>آئی ڈی کارڈ نمبر</h6>
                                    <h6><span class="counter">{{$user->cnic_no}}</span></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-md-6 col-lg-6 col-xl-4 box-col-6">
                    <h5>Sorry, No User Found !!!</h5>
                </div>
            @endif
        </div>
    </div>
@endsection
