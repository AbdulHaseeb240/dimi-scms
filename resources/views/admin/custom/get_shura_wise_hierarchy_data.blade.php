<div class="row g-3 second-row">
    <div class="col-md-3">
        <label for="pms_country_id" class="form-label">Country:</label>
        <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons"
            onchange="loadClients()">
            <option value="">Select Country</option>
           
            @php
                $sessionCountry = session('user_role_levels.country_id');
                // Normalize to array for comparison (for single or JSON value)
                $selectedIds = is_array($sessionCountry)
                    ? $sessionCountry
                    : (json_decode($sessionCountry, true) ?? [$sessionCountry]);
            @endphp
    
            {{--  If $countries is multiple --}}
            @if (isset($countries) && is_array($countries) && isset($countries[0]))
                @foreach ($countries as $country)
                    <option value="{{ $country['id'] }}">
                        {{ $country['name'] }}
                    </option>
                @endforeach
    
            {{-- If $countries is a single object --}}
            @elseif(isset($countries) && isset($countries['id']))
                <option value="{{ $countries['id'] }}"
                    {{ in_array($countries['id'], $selectedIds) ? 'selected' : '' }}>
                    {{ $countries['name'] }}
                </option>
            @endif
        </select>
    
        <span class="text-danger error-message" id="pms_country_id_error"></span>
        @error('pms_country_id')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    
    <div class="col-md-3">
        <label for="client_id" class="form-label">Client:</label>
        <select name="client_id" id="client_id" class="form-select select2-icons"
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
        <select name="department_id" id="department_id" class="form-select select2-icons"
            onchange="clearSearchResults()">
            <option value="">Select Department</option>
        </select>
        <span class="text-danger error-message" id="department_id_error"></span>
        @error('department_id')
        <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="row g-3" id="hierarchyRow">
        <div class="col-md-3" id="level_container">
            <label class="form-label" for="level">Level:</label>
            <select name="level" id="level" class="form-select select2-icons"
                onchange="loadDependentHierarchies()">
                <option value="">Select Level</option>
            </select>
            <span class="text-danger error-message" id="level_error"></span>
            @error('level')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>