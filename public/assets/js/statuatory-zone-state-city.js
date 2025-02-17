
function populateStatutoryZoneDropdown() {
    const statutoryzoneDropdown = document.getElementById('StatutoryZoneSelect');
    statutoryzoneDropdown.innerHTML = '<option value="">Select Zone</option>'; // Reset dropdown

    ZoneData.forEach(zone => {
        const option = document.createElement('option');
        option.value = zone.zone_id;
        option.textContent = zone.zone_name;
        if (zone.zone_id == selectedStatutoryZoneId) {
            option.selected = true; // Pre-select the saved value
        }
        statutoryzoneDropdown.appendChild(option);
    });

    updateStatutoryStateDropdown(); // Load states based on pre-selected zone
}

function updateStatutoryStateDropdown() {
    const statutoryzoneId = document.getElementById('StatutoryZoneSelect').value;
    const statutorystateDropdown = document.getElementById('StatutoryStateSelect');
    statutorystateDropdown.innerHTML = '<option value="">Select State</option>'; // Reset dropdown

    const statutoryselectedZone = ZoneData.find(zone => zone.zone_id == statutoryzoneId);
    if (statutoryselectedZone) {
        statutoryselectedZone.states.forEach(state => {
            const option = document.createElement('option');
            option.value = state.state_id;
            option.textContent = state.state_name;
            if (state.state_id == selectedStatutoryStateId) {
                option.selected = true; // Pre-select the saved value
            }
            statutorystateDropdown.appendChild(option);
        });
    }

    updateStatutoryCityDropdown(); // Load cities based on pre-selected state
}

function updateStatutoryCityDropdown() {
    const statutorystateId = document.getElementById('StatutoryStateSelect').value;
    const statutorycityDropdown = document.getElementById('StatutoryCitySelect');
    statutorycityDropdown.innerHTML = '<option value="">Select City</option>'; // Reset dropdown

    const statutoryselectedZone = ZoneData.find(zone => zone.zone_id == document.getElementById('StatutoryZoneSelect').value);
    if (statutoryselectedZone) {
        const statutoryselectedState = statutoryselectedZone.states.find(state => state.state_id == statutorystateId);
        if (statutoryselectedState) {
            statutoryselectedState.cities.forEach(city => {
                const option = document.createElement('option');
                option.value = city.city_id;
                option.textContent = city.city_name;
                if (city.city_id == selectedStatutoryCityId) {
                    option.selected = true; // Pre-select the saved value
                }
                statutorycityDropdown.appendChild(option);
            });
        }
    }
}


