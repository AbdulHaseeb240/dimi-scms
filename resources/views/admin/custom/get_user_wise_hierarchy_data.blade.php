 <div class="row g-3 second-row">
                            <div class="col-md-3">
                                <label class="form-label" for="role_selection">Selection:</label>
                                <select name="role_selection" id="role_selection" class="form-select select2-icons "
                                    onchange="toggleDropdowns()">
                                    <option value="">Select Role</option>
                                    @if (isset($selections) && is_array($selections))
                                    @foreach ($selections as $selection)
                                    <option value="{{ $selection }}"
                                        {{ session('user_role_levels.user_type') == $selection ? 'selected' : '' }}>
                                        {{ $selection }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                                <span class="text-danger error-message" id="role_selection_error"></span>
                                @error('role_selection')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="pms_country_id" class="form-label">Country:</label>
                                <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons"
                                    onchange="loadClients()">
                                    <option value="">Select Country</option>
                                    @if (isset($countries) && is_array($countries))
                                    <option value="{{ $countries['id'] }}"
                                        {{ session('user_role_levels.country_id') == $countries['id'] ? 'selected' : '' }}>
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