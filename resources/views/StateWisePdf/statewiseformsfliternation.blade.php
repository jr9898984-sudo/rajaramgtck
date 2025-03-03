
<form action="{{ url('/statewise-form') }}" method="GET">
    <div class="row">
        @foreach (['State' => 'State Name', 'FormName' => 'Form Name'] as $id => $label)
            <div class="form-floating col-md-4 mb-3">
                <select id="{{ $id }}" name="{{ $id }}" class="form-control @error($id) is-invalid @enderror">
                    <option value="">Select {{ $label }}</option>
                </select>
                <label for="{{ $id }}" class="ps-4">{{ $label }}</label>
                @error($id)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endforeach
    </div>

    <!-- Submit & Reset Buttons -->
    <div class="form-group mb-4">
        <button class="btn btn-primary" type="submit">Search</button>
        @if(request()->has('FormName'))
            <a href="{{ url('/statewise-form') }}" class="btn btn-dark ms-2">List All</a>
        @endif
    </div>
</form>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    // Inject Laravel variable into JavaScript
    const stateData = @json($stateWiseFormsdata);

    // Function to populate select dropdowns
    function populateSelect(selectId, options, valueKey, displayKey, selectedValue) {
        const $select = $("#" + selectId);
        if (!$select.length) return;

        // Clear previous options and add default
        $select.empty().append(`<option value="">Select ${selectId.replace("Select", "")}</option>`);

        $.each(options, function (index, option) {
            const isSelected = option[valueKey] == selectedValue ? "selected" : "";
            $select.append(`<option value="${option[valueKey]}" ${isSelected}>${option[displayKey]}</option>`);
        });
    }

    // State & Form Dropdowns
    const $stateSelect = $("#State");
    const $formSelect = $("#FormName");

    // Populate State Dropdown
    populateSelect("State", stateData, "state_id", "state_name", "{{ request('State') }}");

    // Function to update form dropdown based on selected state
    function updateFormDropdown() {
        const selectedStateId = $stateSelect.val();
        const selectedState = stateData.find(state => state.state_id == selectedStateId);
        
        if (selectedState) {
            populateSelect("FormName", selectedState.forms, "form_id", "form_name", "{{ request('FormName') }}");
            $formSelect.prop("disabled", false);
        } else {
            $formSelect.html(`<option value="">Select Form Name</option>`).prop("disabled", true);
        }
    }

    // Handle State Change
    $stateSelect.on("change", updateFormDropdown);

    // Preselect Form Dropdown if State is already selected
    if ($stateSelect.val()) {
        updateFormDropdown();
    }
});
</script>