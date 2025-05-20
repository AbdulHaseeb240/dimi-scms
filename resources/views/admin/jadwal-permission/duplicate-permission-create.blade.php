@extends('layout.master')

@section('title', 'Jadwal Permission Entry')
@section('heading', 'Jadwal Permission Entry Form')

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3 needs-validation" id="duplicateForm" method="POST" action="{{ route('jadwal-permission.store') }}" novalidate>
                            @csrf
                            <!-- Hidden field for duplicate_id -->
                            <input type="hidden" name="duplicate_id" value="{{ $permission->id }}">
                            <div class="row g-3 first-row">
                                <div class="col-md-3">
                                    <label class="form-label" for="role_selection">Selection:</label>
                                    <select name="role_selection" id="role_selection" class="form-select" onchange="toggleDropdowns()" required>
                                        <option value="" disabled>Select Role</option>
                                        @if (isset($selections) && is_array($selections))
                                            @foreach ($selections as $selection)
                                                <option value="{{ $selection }}" {{ $permission->role_selection == $selection ? 'selected' : '' }}>
                                                    {{ $selection }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <div class="invalid-feedback">Please select a valid role.</div>
                                </div>
                                <div class="col-md-3">
                                    <label for="pms_country_id" class="form-label">Country:</label>
                                    <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons" onchange="loadClients()" required>
                                        <option value="" disabled>Select Country</option>
                                        @if (isset($countries) && is_array($countries))
                                            @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}" {{ $permission->pms_country_id == $country['id'] ? 'selected' : '' }}>
                                                    {{ $country['name'] }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <div class="invalid-feedback">Please select a valid country.</div>
                                </div>
                                <div class="col-md-3">
                                    <label for="client_id" class="form-label">Client:</label>
                                    <select name="client_id" id="client_id" class="form-select select2-icons" onchange="loadHierarchyLevels()" required>
                                        <option value="" disabled>Select Client</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a valid client.</div>
                                </div>
                                <div class="col-md-3" id="department_container" style="{{ $permission->role_selection === 'Nigran' ? 'display: none;' : '' }}">
                                    <label for="department_id" class="form-label">Department:</label>
                                    <select name="department_id" id="department_id" class="form-select select2-icons">
                                        <option value="" disabled>Select Department</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a valid department.</div>
                                </div>
                            </div>
                            <div class="row g-3" id="hierarchyRow">
                                <div class="col-md-3" id="level_container">
                                    <label class="form-label" for="level">Level:</label>
                                    <select name="level" id="level" class="form-select select2-icons" onchange="loadDependentHierarchies()" required>
                                        <option value="" disabled>Select Level</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a valid level.</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="ad_year">AD Year</label>
                                <select name="ad_year" id="ad_year" class="form-select" required data-current-year="{{ date('Y') }}" data-selected-month="{{ $permission->ad_month }}" data-selected-year="{{ $permission->ad_year }}">
                                    <option value="" disabled>Select Year</option>
                                    @foreach (\App\Helpers\Helper::getCurrentAndNextYears() as $label)
                                        <option value="{{ $label }}" {{ $permission->ad_year == $label ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>   
                                <div class="invalid-feedback">Please select a valid year.</div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="ad_month">AD Month</label>
                                <select name="ad_month" id="ad_month" class="form-select" required>
                                    <option value="" disabled>Select Month</option>
                                    @foreach (config('constants.AD_MONTHS') as $value => $label)
                                        <option value="{{ $value }}" {{ $permission->ad_month == (string)$value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid month.</div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="jadwal_permission">Permission</label>
                                <select name="jadwal_permission" id="jadwal_permission" class="form-select" onchange="toggleReasonField()" required>
                                    <option value="" disabled>Select Option</option>
                                    @foreach (config('constants.JADWAL_PERMISSION_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $permission->jadwal_permission == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid permission.</div>
                            </div>
                            <div class="col-md-6 mt-3" id="reasonContainer" style="{{ $permission->jadwal_permission == '2' ? '' : 'display: none;' }}">
                                <label class="form-label" for="reason">Reason</label>
                                <textarea name="reason" id="reason" class="form-control" rows="3">{{ $permission->reason }}</textarea>
                                <div class="invalid-feedback">Please provide a valid reason.</div>
                            </div>
                            <div class="button-container">
                                <button class="btn btn-light-primary me-3 px-4" type="submit" id="saveButton">Save <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
                                <a href="{{ route('jadwal-permission.index') }}" class="btn btn-light-primary b-r-22">Cancel</a>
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
        $(document).ready(function() {
        const $year = $('#ad_year');
        const $month = $('#ad_month');
        const currentYear = parseInt($year.data('current-year'));
        const selectedMonth = parseInt($year.data('selected-month'));
        const selectedYear = parseInt($year.data('selected-year'));

        const months = $month.find('option[value!=""]').map((_, opt) => ({
            value: opt.value,
            text: opt.text,
            selected: opt.selected
        })).get();

        function updateMonths() {
            const currentSelectedYear = parseInt($year.val()) || selectedYear;
            $month.html('<option value="" disabled>Select Month</option>');

            const availableMonths = currentSelectedYear === currentYear
                ? months.filter(m => parseInt(m.value) >= selectedMonth)
                : months;

            availableMonths.forEach(m => {
                const $option = $('<option>', { value: m.value, text: m.text });
                if (m.selected && (currentSelectedYear !== currentYear || parseInt(m.value) >= selectedMonth)) {
                    $option.prop('selected', true);
                }
                $month.append($option);
            });
        }

        updateMonths();
        $year.on('change', updateMonths);
    });
    $(document).ready(function () {
        // Initialize Select2 for dropdowns
        const dropdowns = [
            { id: "pms_country_id", placeholder: "Select Country" },
            { id: "client_id", placeholder: "Select Client" },
            { id: "department_id", placeholder: "Select Department" },
            { id: "level", placeholder: "Select Level" },
        ];

        dropdowns.forEach((d) => {
            $(`#${d.id}`).select2({ placeholder: d.placeholder, allowClear: false });
        });

        // Clear errors and red border on change
        $(document).on("change", "select, textarea", function () {
            $(this).removeClass("is-invalid");
            $(this).closest(".col-md-3, .col-md-6").find(".invalid-feedback").text("");
            $('#validationError').addClass("d-none");
        });

        // Form submission
        $("#duplicateForm").on("submit", function (e) {
            e.preventDefault();
            if (validateSaveForm()) this.submit();
        });

        // Trigger loadClients on page load if a country is pre-selected
        const selectedCountryId = $("#pms_country_id").val();
        if (selectedCountryId) {
            loadClients(selectedCountryId);
        }

        // Trigger subsequent dropdowns
        $("#pms_country_id").on("change", function () {
            const countryId = $(this).val();
            if (countryId) {
                loadClients(countryId);
            }
        });

        $("#client_id").on("change", function () {
            const clientId = $(this).val();
            if (clientId) {
                loadHierarchyLevels(clientId);
            }
        });

        $("#level").on("change", function () {
            loadDependentHierarchies();
        });
    });

    // Validate Save form
    function validateSaveForm() {
        $(".form-select, .form-control").removeClass("is-invalid");
        $(".invalid-feedback").text("");
        $("#validationError").addClass("d-none");
        let isValid = true;

        const fields = [
            { id: "role_selection", message: "Please select a valid role." },
            { id: "pms_country_id", message: "Please select a valid country." },
            { id: "client_id", message: "Please select a valid client." },
            {
                id: "department_id",
                message: "Please select a valid department.",
                skip: $("#role_selection").val() === "Nigran",
            },
            { id: "level", message: "Please select a valid level." },
            { id: "ad_month", message: "Please select a valid month." },
            { id: "ad_year", message: "Please select a valid year." },
            { id: "jadwal_permission", message: "Please select a valid permission." },
            {
                id: "reason",
                message: "Please provide a valid reason.",
                skip: $("#jadwal_permission").val() !== "2",
            },
        ];

        fields.forEach((field) => {
            if (!field.skip && !$(`#${field.id}`).val()) {
                $(`#${field.id}`).addClass("is-invalid");
                $(`#${field.id}`).closest(".col-md-3, .col-md-6").find(".invalid-feedback").text(field.message);
                isValid = false;
            }
        });

        // Validate dynamic hierarchy dropdowns
        $("#hierarchyRow .hierarchy-dropdown select").each(function () {
            const $dropdown = $(this);
            if (!$dropdown.val()) {
                $dropdown.addClass("is-invalid");
                $dropdown.closest(".hierarchy-dropdown").find(".invalid-feedback").text("Please select a valid hierarchy level.");
                isValid = false;
            }
        });

        return isValid;
    }

    function toggleDropdowns() {
        const role = $("#role_selection").val();
        const $deptContainer = $("#department_container");
        const $deptDropdown = $("#department_id");

        $("#pms_country_id").prop("disabled", true).val("").trigger("change");
        $("#client_id")
            .prop("disabled", true)
            .empty()
            .append('<option value="" disabled selected>Select Client</option>')
            .trigger("change");
        $deptDropdown
            .prop("disabled", true)
            .empty()
            .append('<option value="" disabled selected>Select Department</option>')
            .trigger("change");
        $("#level")
            .prop("disabled", true)
            .empty()
            .append('<option value="" disabled selected>Select Level</option>')
            .trigger("change");
        $("#hierarchyRow").find(".hierarchy-dropdown").remove();

        if (role) {
            $("#pms_country_id").prop("disabled", false);
            if (role === "Nigran") {
                $deptContainer.hide();
                $deptDropdown.prop("disabled", true).val("");
            } else {
                $deptContainer.show();
                $deptDropdown.prop("disabled", true);
            }
            const selectedCountryId = $("#pms_country_id").val();
            if (selectedCountryId) {
                loadClients(selectedCountryId);
            }
        }
    }

    function toggleReasonField() {
        const permission = $("#jadwal_permission").val();
        const $reasonContainer = $("#reasonContainer");
        if (permission === "2") {
            $reasonContainer.show();
        } else {
            $reasonContainer.hide();
            $("#reason").val("");
        }
    }

    function loadClients(countryId) {
        const $clientDropdown = $("#client_id");
        const $deptDropdown = $("#department_id");
        const $levelDropdown = $("#level");

        $clientDropdown
            .empty()
            .append('<option value="" disabled selected>Select Client</option>')
            .prop("disabled", true)
            .trigger("change");
        $deptDropdown
            .empty()
            .append('<option value="" disabled selected>Select Department</option>')
            .prop("disabled", true)
            .trigger("change");
        $levelDropdown
            .empty()
            .append('<option value="" disabled selected>Select Level</option>')
            .prop("disabled", true)
            .trigger("change");
        $("#hierarchyRow").find(".hierarchy-dropdown").remove();

        if (!countryId) return;

        $.ajax({
            url: "{{ route('clients') }}",
            type: "GET",
            data: { countryId },
            beforeSend: () => $clientDropdown.prop("disabled", true),
            success: function (response) {
                $clientDropdown.empty().append('<option value="" disabled selected>Select Client</option>');
                if (response.success && response.data) {
                    $.each(response.data, (key, client) => {
                        $clientDropdown.append(`<option value="${key}">${client}</option>`);
                    });
                    $clientDropdown.prop("disabled", false).trigger("change.select2");

                    // Pre-select the client if it exists
                    const selectedClientId = "{{ $permission->client_id }}";
                    if (selectedClientId && response.data[selectedClientId]) {
                        $clientDropdown.val(selectedClientId).trigger("change");
                    }
                } else {
                    $("#validationErrorMessage").text("No clients found! Please select a different country.");
                    $("#validationError").removeClass("d-none");
                }
            },
            error: () => {
                $("#validationErrorMessage").text("Failed to fetch clients! Please try again.");
                $("#validationError").removeClass("d-none");
            },
            complete: () => $clientDropdown.prop("disabled", false),
        });
    }

    function loadHierarchyLevels(clientId) {
        const role = $("#role_selection").val();
        const $deptDropdown = $("#department_id");
        const $deptContainer = $("#department_container");
        const $levelDropdown = $("#level");

        $deptDropdown
            .empty()
            .append('<option value="" disabled selected>Select Department</option>')
            .prop("disabled", true)
            .trigger("change");
        $levelDropdown
            .empty()
            .append('<option value="" disabled selected>Select Level</option>')
            .prop("disabled", true)
            .trigger("change");
        $("#hierarchyRow").find(".hierarchy-dropdown").remove();

        if (!clientId) return;

        // Load departments if not Nigran
        if (role !== "Nigran") {
            $.ajax({
                url: "{{ route('client.departments') }}",
                type: "GET",
                data: { clientId },
                beforeSend: () => $deptDropdown.prop("disabled", true),
                success: function (response) {
                    $deptDropdown.empty().append('<option value="" disabled selected>Select Department</option>');
                    if (response.success && response.data) {
                        $.each(response.data, (key, dept) => {
                            $deptDropdown.append(`<option value="${key}">${dept}</option>`);
                        });
                        $deptDropdown.prop("disabled", false).trigger("change.select2");

                        // Pre-select the department if it exists
                        const selectedDepartmentId = "{{ $permission->department_id }}";
                        if (selectedDepartmentId && response.data[selectedDepartmentId]) {
                            $deptDropdown.val(selectedDepartmentId).trigger("change");
                        }
                    } else {
                        $("#validationErrorMessage").text("No departments found! Please select a different client.");
                        $("#validationError").removeClass("d-none");
                    }
                },
                error: () => {
                    $("#validationErrorMessage").text("Failed to fetch departments! Please try again.");
                    $("#validationError").removeClass("d-none");
                },
                complete: () => $deptDropdown.prop("disabled", false),
            });
        } else {
            $deptContainer.hide();
            $deptDropdown.prop("disabled", true).val("");
        }

        // Load hierarchy levels
        $.ajax({
            url: "{{ route('hier.levels') }}",
            type: "GET",
            data: { clientId },
            beforeSend: () => $levelDropdown.prop("disabled", true),
            success: function (response) {
                $levelDropdown.empty().append('<option value="" disabled selected>Select Level</option>');
                if (response.success && response.data?.length > 0) {
                    $.each(response.data, (key, level) => {
                        if (level.id !== 48) {
                            $levelDropdown.append(
                                `<option value="${level.id}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}">${level.hl_name}</option>`
                            );
                        }
                    });
                    $levelDropdown.prop("disabled", false).trigger("change.select2");

                    // Pre-select the level if it exists
                    const selectedLevelId = "{{ $permission->level }}";
                    if (selectedLevelId) {
                        $levelDropdown.val(selectedLevelId).trigger("change");
                    }
                } else {
                    $("#validationErrorMessage").text(response.message || "No hierarchy levels found!");
                    $("#validationError").removeClass("d-none");
                }
            },
            error: () => {
                $("#validationErrorMessage").text("Failed to fetch hierarchy levels! Please try again.");
                $("#validationError").removeClass("d-none");
            },
            complete: () => $levelDropdown.prop("disabled", false),
        });
    }

    function loadDependentHierarchies() {
        const selectedOption = $("#level").find("option:selected");
        const hlId = parseInt(selectedOption.data("hl-id"));
        const clientId = $("#client_id").val();
        const countryId = $("#pms_country_id").val();

        // Clear existing hierarchy dropdowns
        $("#hierarchyRow").find(".hierarchy-dropdown").remove();
        if (!hlId || !clientId || !countryId) return;

        // Define hierarchy order
        const hierarchyOrder = [
            { id: 34, name: "ملک" },
            { id: 35, name: "صوبہ / سٹی" },
            { id: 36, name: "ڈویژن" },
            { id: 37, name: "ڈسٹرکٹ/میٹرو پولیٹن" },
            { id: 45, name: "تحصیل/ٹاؤن/زون" },
            { id: 193, name: "سب تحصیل/سب ٹاؤن/ایریا" },
            { id: 46, name: "UC/سیکٹر" },
            { id: 47, name: "وارڈ/سب سیکٹر/ موضع" },
            { id: 48, name: "ذیلی حلقہ" },
        ];

        const levels = [];
        $("#level option").each(function () {
            const hlId = parseInt($(this).data("hl-id"));
            if (!isNaN(hlId)) {
                levels.push({ id: hlId, name: $(this).data("hl-name") });
            }
        });

        levels.sort((a, b) => {
            const aIndex = hierarchyOrder.findIndex((item) => item.id === a.id);
            const bIndex = hierarchyOrder.findIndex((item) => item.id === b.id);
            return aIndex - bIndex;
        });

        const selectedIndex = levels.findIndex((level) => level.id === hlId);
        if (selectedIndex < 0) return;

        // Pre-loaded hierarchy levels
        const hierarchyLevels = @json($permission->hierarchy_levels ? (is_array($permission->hierarchy_levels) ? $permission->hierarchy_levels : json_decode($permission->hierarchy_levels, true)) : []);

        const loadHierarchyDropdown = (hlId, parentHdId, levelName, index, prevDropdownValue = null) => {
            const dropdownId = `hierarchy_dropdown_${index}`;
            const dropdownHtml = `
                <div class="col-md-3 hierarchy-dropdown" data-index="${index}" data-hl-id="${hlId}">
                    <label class="form-label" for="${dropdownId}">${levelName}:</label>
                    <select name="hierarchy_levels[]" id="${dropdownId}" class="form-select select2-icons hierarchy-level" required>
                        <option value="" disabled selected>Select ${levelName}</option>
                    </select>
                    <div class="invalid-feedback">Please select a valid ${levelName}.</div>
                </div>
            `;

            $("#hierarchyRow").append(dropdownHtml);
            const $dropdown = $(`#${dropdownId}`);

            // Initialize Select2
            $dropdown.select2({ placeholder: `Select ${levelName}`, allowClear: false }).trigger("change.select2");

            // Load data for the dropdown
            if (index === 0 || prevDropdownValue) {
                $.ajax({
                    url: "{{ route('org.hier.detail') }}",
                    type: "GET",
                    data: { hl_id: hlId, parent_hd_id: parentHdId, clientId, countryId },
                    success: function (response) {
                        if (response.success && response.hlDetails) {
                            $dropdown.empty().append(`<option value="" disabled selected>Select ${levelName}</option>`);
                            $.each(response.hlDetails, (key, value) => {
                                $dropdown.append(
                                    `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                                );
                            });
                            $dropdown.trigger("change.select2");

                            // Pre-select the hierarchy level if it exists
                            if (hierarchyLevels[index]) {
                                $dropdown.val(hierarchyLevels[index]).trigger("change");
                            }
                        } else {
                            $("#validationErrorMessage").text(
                                response.message || `No data found for ${levelName}. Please try a different selection.`
                            );
                            $("#validationError").removeClass("d-none");
                        }
                    },
                    error: () => {
                        $("#validationErrorMessage").text(`Failed to fetch data for ${levelName}. Please try again.`);
                        $("#validationError").removeClass("d-none");
                    },
                });
            }

            $dropdown.on("change", function () {
                const selectedValue = $(this).val();
                const currentIndex = parseInt($(this).closest(".hierarchy-dropdown").data("index"));

                if (currentIndex < selectedIndex && selectedValue) {
                    const nextDropdown = $(`#hierarchy_dropdown_${currentIndex + 1}`);
                    if (nextDropdown.length) {
                        $.ajax({
                            url: "{{ route('org.hier.detail') }}",
                            type: "GET",
                            data: { hl_id: levels[currentIndex + 1].id, parent_hd_id: selectedValue, clientId, countryId },
                            success: function (response) {
                                if (response.success && response.hlDetails) {
                                    nextDropdown
                                        .empty()
                                        .append(`<option value="" disabled selected>Select ${levels[currentIndex + 1].name}</option>`);
                                    $.each(response.hlDetails, (key, value) => {
                                        nextDropdown.append(
                                            `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                                        );
                                    });
                                    nextDropdown.trigger("change.select2");

                                    // Pre-select the next hierarchy level if it exists
                                    if (hierarchyLevels[currentIndex + 1]) {
                                        nextDropdown.val(hierarchyLevels[currentIndex + 1]).trigger("change");
                                    }
                                } else {
                                    nextDropdown
                                        .empty()
                                        .append(`<option value="" disabled selected>Select ${levels[currentIndex + 1].name}</option>`);
                                    nextDropdown.trigger("change.select2");
                                    $("#validationErrorMessage").text(
                                        response.message || `No data found for ${levels[currentIndex + 1].name}.`
                                    );
                                    $("#validationError").removeClass("d-none");
                                }
                            },
                            error: () => {
                                nextDropdown
                                    .empty()
                                    .append(`<option value="" disabled selected>Select ${levels[currentIndex + 1].name}</option>`);
                                nextDropdown.trigger("change.select2");
                                $("#validationErrorMessage").text(
                                    `Failed to fetch data for ${levels[currentIndex + 1].name}.`
                                );
                                $("#validationError").removeClass("d-none");
                            },
                        });
                    }
                }

                for (let i = currentIndex + 2; i <= selectedIndex; i++) {
                    const subsequentDropdown = $(`#hierarchy_dropdown_${i}`);
                    if (subsequentDropdown.length) {
                        subsequentDropdown
                            .empty()
                            .append(`<option value="" disabled selected>Select ${levels[i].name}</option>`)
                            .trigger("change.select2");
                    }
                }
            });
        };

        for (let i = 0; i <= selectedIndex; i++) {
            loadHierarchyDropdown(levels[i].id, null, levels[i].name, i, i > 0 ? $(`#hierarchy_dropdown_${i-1}`).val() : null);
        }
    }
</script>
@endsection