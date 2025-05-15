@extends('layout.master')

@section('title', 'Permissions Form')
@section('heading', 'Permission Edit')
@section('css')
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            @include('partials.breadcrumb')
            <!-- Breadcrumb end -->

            <!-- Data Table start -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form id="form" method="post" action="{{ route('permissions.update', $permission->id) }}"
                            class="app-form rounded-control row g-3 needs-validation" novalidate>
                            @csrf
                            @method('PATCH')
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label" for="name">Permission Name</label>
                                    <input class="form-control" id="name" name="name" type="text"
                                        placeholder="Permission Name" value="{{ $permission->name }}" required>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter a Permission name.</div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label" for="route">Route</label>
                                    <input class="form-control" id="route" value="{{ $permission->route }}" name="route"
                                        type="text" placeholder="Route" required>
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
                                            <option value="{{ $parent->id }}" {{ ($parent->id == $permission->parent_id) ? 'selected' : ''  }}>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select parent permission if needed.</div>
                                </div>
                            </div>
                            @can('permission-update')
                                <div class="card-footer text-center mt-3">
                                    <button class="btn btn-light-primary b-r-22" type="submit">Update <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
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
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const parentCheckboxes = document.querySelectorAll('.parent-checkbox');

            parentCheckboxes.forEach(parent => {
                parent.addEventListener('change', function () {
                    const parentId = this.getAttribute('data-parent');
                    const children = document.querySelectorAll('.child-checkbox[data-parent="' + parentId + '"]');
                    children.forEach(child => {
                        child.checked = this.checked;
                    });
                });
            });
        });
    </script>
@endsection