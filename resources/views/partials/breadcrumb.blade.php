<div class="row m-1">
    <div class="col-12">
        @if ($errors->any())
            <div class="alert alert-danger dark alert-dismissible fade show" role="alert" id="flashmessage">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div id="flashMessageContainer"></div>
    </div>
    <div class="col-12">
        <h4 class="main-title">@yield('heading')</h4>
        <ul class="app-line-breadcrumbs mb-3">
            <li class="">
                <a class="f-s-14 f-w-500" href="#">
                    <span>
                        <i class="ph-duotone  ph-newspaper f-s-16"></i> Other Pages
                    </span>
                </a>
            </li>
            <li class="active">
                <a class="f-s-14 f-w-500" href="#">@yield('heading')</a>
            </li>
        </ul>
    </div>
</div>