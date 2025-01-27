
@if(isset($StatesData) && !empty($StatesData))
    <script>
        const StateDetails = @json($StatesData);
    </script>
@endif
<script src="{{ asset('assets\js\state-wise-select.js') }}"></script>
