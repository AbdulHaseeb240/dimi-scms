@extends('layout.master')

@section('title', 'Schedule Permission Number')
@section('heading', 'Schedule Permission Number')
@section('css')
    <style>
        .dynamic-field-set {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 15px;
            position: relative;
        }

        .dynamic-field-actions {
            position: absolute;
            top: 5px;
            right: 7px;
        }

        .dynamic-field-actions i {
            cursor: pointer;
            margin-left: 10px;
            font-size: 1rem;
        }

        .select-basic-multiple-four {
            width: 100%;
        }

        .select2-selection__clear {
            font-size: 1rem;
            color: #6c757d;
            margin-right: 8px;
            cursor: pointer;
        }

        .select2-selection__clear:hover {
            color: #007bff;
        }

        [dir="rtl"] .breadcrumb-button-row .text-md-end {
            text-align: end !important;
            /* Force left-align in RTL */
            justify-content: flex-start;
            /* Ensure flex content aligns left */
        }

        #multiDepartField {
            display: none;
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
                    {{-- <a href="{{ route('task.index') }}" class="btn btn-outline-primary b-r-22">List View</a> --}}
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('jd.submission.no.store') }}" id="myForm"
                            class="app-form rounded-control row g-3 needs-validation" novalidate>
                            @csrf
                            <div class="col-md-6">
                                <label class="form-label" for="year">Year:</label>
                                @php
                                $currentYear = date('Y');
                                $currentMonth = date('n'); // 1–12
                                // Next month
                                $nextMonth = $currentMonth == 12 ? 1 : $currentMonth + 1;
                                // If month is December → selected year = next year
                                $selectedYear = $currentMonth == 12 ? $currentYear + 1 : $currentYear;
                                // Years array
                                if ($currentMonth == 12) {
                                    // show next 2 years 
                                    $years = [$currentYear + 1, $currentYear + 2];
                                } else {
                                    // normal condition (current + next year)
                                    $years = [$currentYear, $currentYear + 1];
                                }
                            @endphp
                            
                            <select name="year" id="year" class="form-select" required>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="text-danger error-message" id="year_error"></span>
                                @error('year')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="month">Month:</label>
                                @php
                                    $currentMonthIndex = date('n'); // 1-12
                                    $nextMonthIndex = $currentMonthIndex == 12 ? 1 : $currentMonthIndex + 1; 
                                @endphp

                                <select name="month" id="month" class="form-select" required>
                                    <option value="{{ $nextMonthIndex }}" selected>{{ $months[$nextMonthIndex - 1] }}
                                    </option>
                                </select>
                                <span class="text-danger error-message" id="month_error"></span>
                                @error('month')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4" id="roleField">
                                <label class="form-label">Selection</label>
                                <select name="role_selection" id="role_selection" class="form-select">
                                    <option value="">Select role_selection</option>
                                    <option value="Shuba Zimadar" {{ old('role_selection') == 'Shuba Zimadar' ? 'selected' : '' }}>Shuba Zimadar</option>
                                    <option value="Nigran" {{ old('role_selection') == 'Nigran' ? 'selected' : '' }}>Nigran
                                    </option>
                                </select>
                                <div class="invalid-feedback">Please select a valid role selection.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="countryField">
                                <label class="form-label">Country</label>
                                <select name="pms_country_id" id="pms_country_id" class="form-select">
                                    <option value="">Select Country</option>
                                    @if (isset($countries) && is_array($countries))
                                        @foreach ($countries as $country)
                                            <option value="{{ $country['id'] }}">{{ $country['name'] }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select a valid Countries.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="clientField">
                                <label class="form-label">Client</label>
                                <select name="client_id" id="client_id" class="form-select" disabled>
                                    <option value="">Select Client</option>
                                    @if (isset($clients) && is_array($clients))
                                        @foreach ($clients as $client)
                                            <option value="{{ $client['id'] }}">{{ $client['name'] }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select a valid client.</div>
                            </div>


                            <div class="col-md-4 conditional-field" id="departField">
                                <label class="form-label">Department</label>
                                <select name="department_id" id="department_id" class="form-select" disabled>
                                    <option value="">Select Department</option>
                                    @if (isset($departments) && is_array($departments))
                                        @foreach ($departments as $department)
                                            <option value="{{ $department['id'] }}">{{ $department['name'] }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select a valid department.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="levelField">
                                <label class="form-label">Level</label>
                                <select name="level" id="level" class="form-select" disabled>
                                    <option value="">Select Level</option>
                                    @if (old('level'))
                                        <option value="{{ old('level') }}" selected>{{ old('level') }}</option>
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select a valid level.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="jadwalType">
                                <label class="form-label">Jadwal Type</label>
                                <select name="jadwal_type" id="jadwal_type" class="form-select">
                                    <option value="">Select Jadwal Type</option>
                                    <option value="1" {{ old('jadwal_type') == '1' ? 'selected' : '' }}>Advance Jadwal
                                    </option>
                                    <option value="2" {{ old('jadwal_type') == '2' ? 'selected' : '' }}>Practical Jadwal
                                    </option>
                                </select>
                                <div class="invalid-feedback">Please select a valid jadwalType.</div>
                            </div>
                            <div class="app-divider-v dotted"></div>
                            <div class="d-flex justify-content-start">
                                <h4>Point Setting</h4>
                            </div>
                            <div id="pointSettingFields">
                                @if (old('point_settings') && is_array(old('point_settings')))
                                    @foreach (old('point_settings') as $index => $pointSetting)
                                        @php $ps = is_array($pointSetting) ? $pointSetting : []; @endphp
                                        <div class="dynamic-field-set row g-3" data-index="{{ $index }}">
                                            <div class="col-md-3">
                                                <input class="form-control" id="day_from{{ $index }}"
                                                    name="point_settings[{{ $index }}][day_from]" required type="number"
                                                    value="{{ $ps['day_from'] ?? '' }}" placeholder="Day From">
                                                <div class="invalid-feedback">Please provide a valid day_from.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-control" id="day_to{{ $index }}"
                                                    name="point_settings[{{ $index }}][day_to]" required type="number"
                                                    value="{{ $ps['day_to'] ?? '' }}" placeholder="Day To">
                                                <div class="invalid-feedback">Please provide a valid day_to.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-control" id="number_obtain{{ $index }}"
                                                    name="point_settings[{{ $index }}][number_obtain]" required type="number"
                                                    value="{{ $ps['number_obtain'] ?? '' }}" placeholder="Number Obtained">
                                                <div class="invalid-feedback">Please provide a valid number obtained.</div>
                                            </div>

                                            <div class="col-md-3">
                                                <select class="form-select" id="status{{ $index }}"
                                                    name="point_settings[{{ $index }}][status]" required>
                                                    <option disabled selected value="">select the option</option>
                                                    @foreach (config('constants.POINT_SETTING_STATUS_OPTIONS') as $value => $label)
                                                        <option value="{{ $value }}" {{ (string) ($ps['status'] ?? '') === (string) $value ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">Please select a valid status.</div>

                                                <div class="dynamic-field-actions">
                                                    <i class="fa fa-trash remove-point-setting"></i>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="dynamic-field-set row g-3" data-index="0">
                                        <div class="col-md-3">
                                            <input class="form-control" id="day_from0" name="point_settings[0][day_from]"
                                                required type="number" value="{{ old('point_settings.0.day_from') }}"
                                                placeholder="Day From">
                                            <div class="invalid-feedback">Please provide a valid day_from.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" id="day_to0" name="point_settings[0][day_to]" required
                                                type="number" value="{{ old('point_settings.0.day_to') }}" placeholder="Day To">
                                            <div class="invalid-feedback">Please provide a valid day_to.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" id="number_obtain0"
                                                name="point_settings[0][number_obtain]" required type="number"
                                                value="{{ old('point_settings.0.number_obtain') }}"
                                                placeholder="Number Obtained">
                                            <div class="invalid-feedback">Please provide a valid number obtained.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select" id="status0" name="point_settings[0][status]" required>
                                                <option disabled selected value="">select the option</option>
                                                @foreach (config('constants.POINT_SETTING_STATUS_OPTIONS') as $value => $label)
                                                    <option value="{{ $value }}" {{ old('point_settings.0.status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Please select a valid status.</div>
                                            <div class="dynamic-field-actions">
                                                <!-- Default set ke liye delete icon nahi -->
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-outline-primary add-point-setting"><i
                                        class="fa fa-plus"></i> Add Point</button>
                            </div>
                            <div class="col-12 d-flex justify-content-center">
                                <button class="btn btn-outline-primary b-r-22" type="submit">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script>
        window.AppRoutes = {
            clients: "{{ route('clients') }}",
            clientDepartments: "{{ route('client.departments') }}",
            hierarchyLevels: "{{ route('hier.levels') }}"
        };
        window.formOldValues = @json(old());
        window.taskData = {
            pointSettingStatusOptions: {!! json_encode(config('constants.POINT_SETTING_STATUS_OPTIONS')) !!}
        };
    </script>
    <script src="{{ asset('js/jd-submission-number/create.js') }}"></script>
@endsection