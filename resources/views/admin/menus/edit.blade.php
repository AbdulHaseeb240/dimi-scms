@extends('layout.master')

@section('title', 'Menus Form')
@section('heading', 'Menu Edit')
@section('css')
<style>
    [dir="rtl"] .breadcrumb-button-row .text-md-end {
            text-align: end !important;
            /* Force left-align in RTL */
            justify-content: flex-start;
            /* Ensure flex content aligns left */
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
            }

            /* Ensure button alignment on mobile */
            .breadcrumb-button-row .text-md-end {
                text-align: end;
                /* Maintain alignment */
            }
        }
</style>
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb and Button Row -->
            <div class="row align-items-center mb-3 breadcrumb-button-row">
                <div class="col-12 col-md-auto">
                    @include('partials.breadcrumb')
                </div>
                <div class="col-12 col-md text-md-end">
                    <a href="{{ route('menus.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
                </div>
            </div>
            <!-- Data Table start -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form id="form" method="post" action="{{ route('menus.update', [$parents->id]) }}"
                            class="app-form rounded-control row g-3 needs-validation" novalidate>
                            @csrf
                            @method('PATCH')
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="title">Title</label>
                                    <input class="form-control" id="title" name="title" type="text"
                                        value="{{ $parents->title }}" placeholder="Title" required>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter a Title.</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="route">Route</label>
                                    <input class="form-control" id="route" name="route" value="{{ $parents->route }}"
                                        type="text" placeholder="Route  ">
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter a Route.</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="permission_name">Permission Name</label>
                                    <input class="form-control" id="permission_name" value="{{ $parents->permission_name }}"
                                        name="permission_name" type="text" placeholder="Permission Name" required>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter a Permission Name.</div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="icon">Icon</label>
                                    <input class="form-control" id="icon" name="icon" value="{{ $parents->icon }}"
                                        type="text" placeholder="Icon" required>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter a Icon.</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="parent_id">Parent Menus (optional)</label>
                                    <select class="form-select" id="parent_id" name="parent_id">
                                        <option value="">Select Parent (if any)</option>
                                        @foreach ($parentMenu as $parent)
                                            <option value="{{ $parent->id }}" {{ ($parent->id == $parents->parent_id) ? 'selected' : ''  }}>
                                                {{ $parent->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select parent permission if needed.</div>
                                </div>
                            </div>

                            @can('menu-update')
                            <div class="card-footer text-center mt-3">
                                <button class="btn btn-outline-primary b-r-22" type="submit">Update</button>
                            </div>
                            @endcan
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection

@section('script')
@endsection