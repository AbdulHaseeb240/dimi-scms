<div class="container mainCon">
    <div class="app-divider-v dotted"></div>
    <div class="row">
        <div class="col-12">
            <button class="btn btn-light-warning mt-2" type="button" id="RemoveCloneDiv">Remove Permissions</button>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <label class="form-label" for="role">Role</label>
            <select name="permissions[INDEX][role_id]" class="form-select role">
                @foreach($data['roles'] as $key => $val)
                    <option value="{{ $key }}" {{ $data['user']->roles->contains($key) ? 'selected' : '' }}>
                        {{ $val }}
                    </option>
                @endforeach
            </select>
            <div class="valid-feedback">Looks good!</div>
            <div class="invalid-feedback">Please select a valid state.</div>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="role_selection">Selection:</label>
            <select name="permissions[INDEX][role_selection]" id="role_selection" class="form-select role_selection">
                <option value="">Select Role</option>
                @if (isset($data['selections']) && is_array($data['selections']))
                    @foreach ($data['selections'] as $selection)
                        <option value="{{ $selection }}" {{ old('role_selection') == $selection ? 'selected' : '' }}>
                            {{ $selection }}
                        </option>
                    @endforeach
                @endif
            </select>
            <span class="text-danger error-message" id="role_selection_error_INDEX"></span>
            @error('permissions.*.role_selection')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="col-md-3">
            <label for="pms_country_id" class="form-label">Country:</label>
            <select name="permissions[INDEX][pms_country_id]" id="pms_country_id" class="form-select pms_country_id" required>
                <option value="">Select Country</option>
                @if (isset($data['countries']['data']['data']) && is_array($data['countries']['data']['data']))
                    @foreach ($data['countries']['data']['data'] as $country)
                        <option value="{{ $country['id'] }}">{{ $country['name'] }}</option>
                    @endforeach
                @endif
            </select>
            <span class="text-danger error-message" id="pms_country_id_error_INDEX"></span>
            @error('permissions.*.pms_country_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="row g-3 second-row">
        <div class="col-md-3">
            <label for="client_id" class="form-label">Client:</label>
            <select name="permissions[INDEX][client_id]" id="client_id" class="form-select client_id">
                <option value="">Select Client</option>
            </select>
            <span class="text-danger error-message" id="client_id_error_INDEX"></span>
            @error('permissions.*.client_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="col-md-3 department_container">
            <label for="department_id" class="form-label">Department:</label>
            <select name="permissions[INDEX][department_id]" id="department_id" class="form-select department_id">
                <option value="">Select Department</option>
            </select>
            <span class="text-danger error-message" id="department_id_error_INDEX"></span>
            @error('permissions.*.department_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="col-md-3" id="level_container">
            <label class="form-label" for="level">Level:</label>
            <select name="permissions[INDEX][hl_id]" id="level" class="form-select level">
                <option value="">Select Level</option>
            </select>
            <span class="text-danger error-message" id="level_error_INDEX"></span>
            @error('permissions.*.hl_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="row">
        <div class="row g-3 hierarchyRow"></div>
    </div>
</div>