@extends('layout.master')

@section('title', 'Permissions Form')
@section('heading', 'Permission Create')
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
                    <a href="{{ route('permissions.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
                </div>
            </div>

            <!-- Data Table start -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="form" method="post" action="{{ route('permissions.store') }}"
                                class="app-form rounded-control row g-3 needs-validation" novalidate>
                                @csrf

                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label" for="title">Permission Title</label>
                                        <input class="form-control" id="title" name="title" type="text"
                                            placeholder="Permission Title" required>
                                        <div class="valid-feedback">Looks good!</div>
                                        <div class="invalid-feedback">Please enter a Permission Title.</div>
                                    </div>
                                </div>
                                 <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label" for="name">Permission Name</label>
                                        <input class="form-control" id="name" name="name" type="text"
                                            placeholder="Permission Name" required>
                                        <div class="valid-feedback">Looks good!</div>
                                        <div class="invalid-feedback">Please enter a Permission name.</div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label" for="route">Route</label>
                                        <input class="form-control" id="route" name="route" type="text" placeholder="Route"
                                            required>
                                        <div class="valid-feedback">Looks good!</div>
                                        <div class="invalid-feedback">Please enter a Route name.</div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label" for="parent_id">Parent Permission (optional)</label>
                                        <select class="form-select" id="parent_id" name="parent_id">
                                            <option value="">Select Parent (if any)</option>
                                            @foreach ($parentPermissions as $parent)
                                                <option value="{{ $parent->id }}">{{ $parent->name }} </option>
                                            @endforeach
                                        </select>
                                        <div class="valid-feedback">Looks good!</div>
                                        <div class="invalid-feedback">Please select parent permission if needed.</div>
                                    </div>
                                </div>
                                @can('permission-store')
                                    <div class="card-footer text-center mt-3">
                                        <button class="btn btn-outline-primary b-r-22" type="submit">Save</button>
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