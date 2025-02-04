

@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

<!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company',isset($childLabour) ? $childLabour->company_id : '',));
let selectedEntityId = @json(old('entity', isset($childLabour) ? $childLabour->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($childLabour) ? $childLabour->branch_entity_id : ''));


</script>


<script src="{{ asset('assets/js/select-compines.js') }}"></script>
<script src="{{ asset('assets/js/zone-state-city.js') }}"></script>

@if(isset($ZoneData) && !empty($ZoneData))
    <script>
        const ZoneData = @json($ZoneData);
    </script>
@endif

<script>
    // Pre-selected values (repopulating from old form data or database)
    let selectedZoneId = @json(old('workingZoneSelect', isset($job_data) ? $job_data->working_zone_id : ''));
    let selectedStateId = @json(old('workingStateSelect', isset($job_data) ? $job_data->working_state_id : ''));
    let selectedCityId = @json(old('workingCitySelect', isset($job_data) ? $job_data->working_city_id : ''));
</script>
<script src="{{ asset('assets/js/statuatory-zone-state-city.js') }}"></script>

@if(isset($ZoneData) && !empty($ZoneData))
    <script>
        const ZoneData = @json($ZoneData);
    </script>
@endif
<script>
    // Pre-selected values (repopulating from old form data or database)
    let selectedStatutoryZoneId = @json(old('StatutoryZoneSelect', isset($job_data) ? $job_data->statutory_zone_id : ''));
    let selectedStatutoryStateId = @json(old('StatutoryStateSelect', isset($job_data) ? $job_data->statutory_state_id : ''));
    let selectedStatutoryCityId = @json(old('StatutoryCitySelect', isset($job_data) ? $job_data->statutory_city_id : ''));
</script>