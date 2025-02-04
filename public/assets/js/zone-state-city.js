function populateZoneDropdown() {
    const zoneDropdown = document.getElementById('workingZoneSelect');
    zoneDropdown.innerHTML = '<option value="">Select Zone</option>'; // Reset dropdown

    ZoneData.forEach(zone => {
        const option = document.createElement('option');
        option.value = zone.zone_id;
        option.textContent = zone.zone_name;
        if (zone.zone_id == selectedZoneId) {
            option.selected = true; // Pre-select the saved value
        }
        zoneDropdown.appendChild(option);
    });

    updateStateDropdown(); // Load states based on pre-selected zone
}

function updateStateDropdown() {
    const zoneId = document.getElementById('workingZoneSelect').value;
    const stateDropdown = document.getElementById('workingStateSelect');
    stateDropdown.innerHTML = '<option value="">Select State</option>'; // Reset dropdown

    const selectedZone = ZoneData.find(zone => zone.zone_id == zoneId);
    if (selectedZone) {
        selectedZone.states.forEach(state => {
            const option = document.createElement('option');
            option.value = state.state_id;
            option.textContent = state.state_name;
            if (state.state_id == selectedStateId) {
                option.selected = true; // Pre-select the saved value
            }
            stateDropdown.appendChild(option);
        });
    }

    updateCityDropdown(); // Load cities based on pre-selected state
}

function updateCityDropdown() {
    const stateId = document.getElementById('workingStateSelect').value;
    const cityDropdown = document.getElementById('workingCitySelect');
    cityDropdown.innerHTML = '<option value="">Select City</option>'; // Reset dropdown

    const selectedZone = ZoneData.find(zone => zone.zone_id == document.getElementById('workingZoneSelect').value);
    if (selectedZone) {
        const selectedState = selectedZone.states.find(state => state.state_id == stateId);
        if (selectedState) {
            selectedState.cities.forEach(city => {
                const option = document.createElement('option');
                option.value = city.city_id;
                option.textContent = city.city_name;
                if (city.city_id == selectedCityId) {
                    option.selected = true; // Pre-select the saved value
                }
                cityDropdown.appendChild(option);
            });
        }
    }
}





