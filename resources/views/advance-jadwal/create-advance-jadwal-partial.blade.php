@foreach ($dates as $date)

        <div class="date-header">
            <span>{{ $date->format('d M y, D') }}</span>
            <button type="button" class="add-field-btn"><span class="plus-icon"></span></button>
        </div>
        @php
            $dateString = $date->format('Y-m-d');
            $entries = $savedEntries[$dateString] ?? [];
            $entryCount = count($entries);
            $madaniDayEntries = $madaniEntries[$dateString] ?? [];
            $selectedEntries = $selectedHierarchyEntries[$dateString] ?? [];
        @endphp
        @foreach ($entries as $index => $entry)
            <div class="col-12 field-container mt-2" data-index="{{ $index }}" data-date="{{ $dateString }}">
                @if (!empty($entry['id']))
                    <input type="hidden" name="id[{{ $dateString }}][{{ $index }}]" value="{{ $entry['id'] }}">
                @endif
                <div class="row g-3 field-row">
                    <div class="col-md-3">
                        <select class="form-control" name="work[{{ $dateString }}][{{ $index }}]">
                            <option value="" disabled {{ empty($entry['work']) ? 'selected' : '' }}>Select the work</option>
                            @foreach ($workTypes as $workType)
                                @php
                                    $isUsedInMonth = !empty($usedWorkTypes) && in_array($workType['heading'], $usedWorkTypes);
                                @endphp
                                <option value="{{ $workType['heading'] }}" data-id="{{ $workType['id'] }}"
                                data-client-id="{{ $workType['client_id'] }}"
                                data-country-id="{{ $workType['pms_country_id'] }}"
                                data-dept-id="{{ $workType['department_id'] }}"
                                data-meeting-type ="{{ $workType['meeting_type'] }}"
                                data-level-task="{{ $workType['level_task'] }}"
                                data-level-id="{{ $workType['level'] }}"
                                data-task-selected-hl-id="{{ $workType['task_selected_hd_id'] ?? '' }}"
                                {{ isset($entry['work']) && $entry['work'] == $workType['heading'] ? 'selected' : '' }}>
                                    {{ ucfirst($workType['heading']) }} (Target: {{ $workType['target'] }})
                                </option>
                                <style>
                                    option[value="{{ $workType['heading'] }}"] {
                                        background-color: {{ $isUsedInMonth ? '#ffffff' : '#8C76F0' }};
                                    }
                                </style>
                            @endforeach
                        </select>
                        <input type="hidden" name="task_id[{{ $dateString }}][{{ $index }}]" value="{{ $entry['task_id'] ?? '' }}"> <!-- Add this -->
                    </div>
                    <div class="col-md-3">
                        <input class="form-control" name="place[{{ $dateString }}][{{ $index }}]" type="text" placeholder="Enter the place" value="{{ $entry['place'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-secondary b-r-22 toggle-btn">More Information</button>
                    </div>
                    @if (substr($dateString, 0, 7) !== now()->format('Y-m'))
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger delete-entry" data-id="{{ $entry['id'] }}" data-date="{{ $dateString }}" data-index="{{ $index }}">
                                <span class="text-white">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>
                <div class="additional-fields" style="{{ !empty($entry['start_time']) || !empty($entry['end_time']) || !empty($entry['more_info']) ? 'display: block;' : 'display: none;' }}">
                    <div class="row g-3 additional-fields-group">
                        <div class="col-md-4">
                            <label class="form-label">Start Time</label>
                            <input class="form-control" name="start_time[{{ $dateString }}][{{ $index }}]" type="time" value="{{ $entry['start_time'] ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">End Time</label>
                            <input class="form-control" name="end_time[{{ $dateString }}][{{ $index }}]" type="time" value="{{ $entry['end_time'] ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">More Information</label>
                            <input class="form-control" name="more_info[{{ $dateString }}][{{ $index }}]" type="text" placeholder="More Information" value="{{ $entry['more_info'] ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        @foreach ($selectedEntries as $index => $selected)
        @php
        // Determine background class based on role_id
        $bgColor = in_array($selected['role_id'] ?? null, [RUKNE_SHURA, NIGRAN_RUKNE_SHURA, OVERSEAS]) 
            ? '#fab5ee' 
            : '#f3f4c6';
        $role_name = in_array($selected['role_id'] ?? null, [RUKNE_SHURA, NIGRAN_RUKNE_SHURA, OVERSEAS]) 
            ? $selected['role_name'] 
            : 'Nigran';    
         @endphp
        <div class="col-12 field-container mt-2 hierarchy-selected" 
        data-date="{{ $dateString }}" data-index="{{ $index }}" style="background-color: {{ $bgColor }};">
        <div class="row g-3 field-row">
            <div class="col-md-3">
                <select class="form-control" name="work[{{ $dateString }}][{{ $index }}]"  disabled>
                    <option value="{{ $selected['work'] }}" data-id="{{ $selected['id'] }}"
                        data-client-id="{{ $selected['client_id'] }}"
                        data-country-id="{{ $selected['pms_country_id'] }}"
                        data-dept-id="{{ $selected['department_id'] }}"
                        data-meeting-type="{{ $selected['meeting_type'] }}"
                        data-level-task="{{ $selected['level_task'] }}"
                        data-level-id="{{ $selected['level'] }}"
                        data-task-selected-hl-id="{{ $selected['task_selected_hd_id'] ?? '' }}" 
                        data-assign-task = true>
                        {{ ucfirst($selected['work']) }} 
                    </option>
                </select>
                <input type="hidden" name="selected_ad_jd_id[{{ $dateString }}][{{ $index }}]" 
                    value="{{ $selected['id'] }}">
                <input type="hidden" name="selected_task_id[{{ $dateString }}][{{ $index }}]" 
                    value="{{ $selected['task_id'] }}">
                <input type="hidden" name="selected_work[{{ $dateString }}][{{ $index }}]" 
                    value="{{ $selected['work'] }}">
                <input type="hidden" name="selected_task_selected_hd_id[{{ $dateString }}][{{ $index }}]" 
                    value="{{ $selected['task_selected_hd_id']}}">      
                      
            </div>
            <div class="col-md-3">
                <input class="form-control" type="text" name="place[{{ $dateString }}][{{ $index }}]" 
                    value="{{ $selected['place'] }}" readonly>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary b-r-22 toggle-btn">
                    More Information
                </button>
            </div>
            <div class="col-md-1">
                <span class="badge bg-secondary">{{ $role_name }}</span>
            </div>
        </div>

        <div class="additional-fields"
        style="display:none">
            <div class="row g-3 additional-fields-group">
                <div class="col-md-3">
                    <label class="form-label">Start Time</label>
                    <input class="form-control" 
                        name="selected_start_time[{{ $dateString }}][{{ $index }}]" 
                        type="time" 
                        value="{{ $selected['start_time'] ?? '' }}" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Time</label>
                    <input class="form-control" 
                        name="selected_end_time[{{ $dateString }}][{{ $index }}]" 
                        type="time" 
                        value="{{ $selected['end_time'] ?? '' }}" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">More Information</label>
                    <input class="form-control" 
                        name="selected_more_info[{{ $dateString }}][{{ $index }}]" 
                        type="text" 
                        placeholder="More Information" 
                        value="{{ $selected['more_info'] ?? '' }}" readonly>
                </div>
            </div>
        </div>
        </div>
        @endforeach
        {{-- 🔹 Madani Mashwara entries --}}
        @foreach ($madaniDayEntries as $index => $madaniEntry)
        <div class="col-12 field-container mt-2 madani-mashwara" data-date="{{ $dateString }}" data-index="{{ $index }}">
            <div class="row g-3 field-row">
                <div class="col-md-4">
                    <input class="form-control" type="text" value="{{ $madaniEntry['work'] }}" readonly>
                    <input type="hidden" name="madni_mashwara_id[{{ $dateString }}][{{ $index }}]" value="{{ $madaniEntry['madni_mashwara_id'] }}">
                    @if (!empty($madaniEntry['id']))
                        <input type="hidden" name="madani_id[{{ $dateString }}][{{ $index }}]" value="{{ $madaniEntry['id'] }}">
                    @endif
                </div>
                <div class="col-md-4">
                    <input class="form-control" type="text" value="{{ $madaniEntry['place'] }}" name="madani_place[{{ $dateString }}][{{ $index }}]" readonly>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-secondary b-r-22 toggle-btn">More Information</button>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ $madaniEntry['role_selection'] }}</label>
                </div>
            </div>
            <div class="additional-fields" style="display: none;">
                <div class="row g-3 additional-fields-group">
                    <div class="col-md-4">
                        <label class="form-label">Start Time</label>
                        <input class="form-control" name="madani_start_time[{{ $dateString }}][{{ $index }}]" type="time" value="{{ $madaniEntry['start_time'] }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Time</label>
                        <input class="form-control" name="madani_end_time[{{ $dateString }}][{{ $index }}]" type="time" value="{{ $madaniEntry['end_time'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">More Information</label>
                        <input class="form-control" name="madani_more_info[{{ $dateString }}][{{ $index }}]" type="text" value="{{ $madaniEntry['more_info'] ?? '' }}" readonly>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        @if (empty($entries))
            <div class="col-12 field-container mt-2" data-index="0" data-date="{{ $dateString }}">
                <div class="row g-3 field-row">
                    <div class="col-md-4">
                        <select class="form-control" name="work[{{ $dateString }}][0]">
                            <option value="" disabled selected>Select the work</option>
                            @foreach ($workTypes as $workType)
                                <option value="{{ $workType['heading'] }}" data-id="{{ $workType['id'] }}" 
                                data-client-id="{{ $workType['client_id'] }}"
                                data-country-id="{{ $workType['pms_country_id'] }}"
                                data-dept-id="{{ $workType['department_id'] }}"
                                data-meeting-type="{{ $workType['meeting_type'] }}"
                                data-level-task="{{ $workType['level_task'] }}"
                                data-level-id="{{ $workType['level'] }}"
                                data-task-selected-hl-id="{{ $workType['task_selected_hd_id'] ?? '' }}"
                                >
                                    {{ ucfirst($workType['heading']) }} (Target: {{ $workType['target'] }})
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="task_id[{{ $dateString }}][0]" value=""> <!-- Add this -->
                    </div>
                    <div class="col-md-4">
                        <input class="form-control" name="place[{{ $dateString }}][0]" type="text" placeholder="Enter the place">
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-secondary b-r-22 toggle-btn">More Information</button>
                    </div>
                </div>
                <div class="additional-fields" style="display: none;">
                    <div class="row g-3 additional-fields-group">
                        <div class="col-md-4">
                            <label class="form-label">Start Time</label>
                            <input class="form-control" name="start_time[{{ $dateString }}][0]" type="time">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">End Time</label>
                            <input class="form-control" name="end_time[{{ $dateString }}][0]" type="time">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">More Information</label>
                            <input class="form-control" name="more_info[{{ $dateString }}][0]" type="text" placeholder="More Information">
                        </div>
                    </div>
                </div>
            </div>
        @endif
@endforeach
<script>
   $('select[name^="work"]').each(function () {
    const selectedOption = $(this).find(':selected');
    if (selectedOption.val()) $(this).trigger('change');
   });  
</script>
    