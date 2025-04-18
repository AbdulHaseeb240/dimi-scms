@extends('layout.master')

@section('title', 'Role Form')
@section('heading', 'Role Create')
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
                            <form id="form" method="POST" action="{{ route('roles.update', $role->id) }}"
                                class="needs-validation">
                                @csrf
                                @method('PATCH')

<<<<<<< HEAD
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label" for="role_name">Role Name:</label>
                                    <input type="text" class="form-control" readonly value="{{ $role->name }}">
                                </div>
                            </div>

                            <div class="accordion app-accordion accordion-secondary mt-3" id="permissionAccordion">
                                @foreach($permission as $parent)
                                <div class="accordion-item mb-2">

                                    <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-2">
                                        <div class="form-check m-0">
                                            <input type="checkbox"
                                                class="form-check-input parent-checkbox"
                                                value="{{ $parent->id }}"
                                                data-parent="{{ $parent->id }}"
                                                name="permission[]"
                                                {{ in_array($parent->id, $rolePermissions) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold">{{ $parent->name }}</label>
                                        </div>

                                        @if($parent->children->count())
                                        <button class="btn btn-sm btn-light" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapse{{ $parent->id }}"
                                            aria-expanded="false"
                                            aria-controls="collapse{{ $parent->id }}">
                                            <i class="fa-solid fa-angle-down fa-fw"></i>
                                        </button>
                                        @endif
=======
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label" for="role_name">Role Name:</label>
                                        <input type="text" class="form-control" readonly value="{{ $role->name }}">
>>>>>>> 0ddf5fb79d6afeda7eec5b2a4415fb3d1f718461
                                    </div>
                                </div>

<<<<<<< HEAD
                                    @if($parent->children->count())
                                    <div id="collapse{{ $parent->id }}" class="accordion-collapse collapse" data-bs-parent="#permissionAccordion">
                                        <div class="accordion-body">
                                            @foreach($parent->children as $child)
                                            <div class="form-check ms-3">
                                                <input class="form-check-input child-checkbox"
                                                    type="checkbox"
                                                    name="permission[]"
                                                    value="{{ $child->id }}"
                                                    data-parent="{{ $parent->id }}"
                                                    {{ in_array($child->id, $rolePermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label">{{ $child->name }}</label>
=======
                                <div class="accordion app-accordion accordion-secondary mt-3" id="permissionAccordion">
                                    @foreach ($permission as $parent)
                                        <div class="accordion-item mb-2">

                                            <div
                                                class="accordion-header d-flex align-items-center justify-content-between px-3 py-2">
                                                <div class="form-check m-0">
                                                    <input type="checkbox" class="form-check-input parent-checkbox"
                                                        value="{{ $parent->id }}" data-parent="{{ $parent->id }}"
                                                        name="permission[]"
                                                        {{ in_array($parent->id, $rolePermissions) ? 'checked' : '' }}>
                                                    <label
                                                        class="form-check-label fw-semibold">{{ $parent->ur_name }}</label>
                                                </div>

                                                @if ($parent->children->count())
                                                    <button class="btn btn-sm btn-light" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapse{{ $parent->id }}" aria-expanded="false"
                                                        aria-controls="collapse{{ $parent->id }}">
                                                        <i class="fa-solid fa-angle-down fa-fw"></i>
                                                    </button>
                                                @endif
>>>>>>> 0ddf5fb79d6afeda7eec5b2a4415fb3d1f718461
                                            </div>

                                            @if ($parent->children->count())
                                                <div id="collapse{{ $parent->id }}" class="accordion-collapse collapse"
                                                    data-bs-parent="#permissionAccordion">
                                                    <div class="accordion-body">
                                                        @foreach ($parent->children as $child)
                                                            <div class="form-check ms-3">
                                                                <input class="form-check-input child-checkbox"
                                                                    type="checkbox" name="permission[]"
                                                                    value="{{ $child->id }}"
                                                                    data-parent="{{ $parent->id }}"
                                                                    {{ in_array($child->id, $rolePermissions) ? 'checked' : '' }}>
                                                                <label
                                                                    class="form-check-label">{{ $child->ur_name }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif

                                        </div>
                                    @endforeach
                                </div>

                                <div class="card-footer text-center mt-3">
                                    <button class="btn btn-primary" type="submit">Submit form</button>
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
    <script src="{{ asset('assets/js/formvalidation.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const parentCheckboxes = document.querySelectorAll('.parent-checkbox');

            parentCheckboxes.forEach(parent => {
                parent.addEventListener('change', function() {
                    const parentId = this.getAttribute('data-parent');
                    const children = document.querySelectorAll('.child-checkbox[data-parent="' +
                        parentId + '"]');
                    children.forEach(child => {
                        child.checked = this.checked;
                    });
                });
            });
        });
    </script>
@endsection
