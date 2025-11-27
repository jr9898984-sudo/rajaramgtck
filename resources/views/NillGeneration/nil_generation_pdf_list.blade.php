<div class="wrapper">
    <div class="container-fluid px-4">
        <h1 class="mt-4">PDF Generation</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard / PDF Generation</li>
        </ol>

        <div class="content-page">
            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            {{-- Search Form --}}
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Nill Generation</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/nil-generation-pdflist') }}" method="GET">
                                @include('states.state_wise_format')
                            </form>

                            {{-- PDF Table --}}
                            <div class="table-responsive mt-3">
                                <table id="easeComplieance" data-datatable class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch Code</th>
                                            <th>Branch Name</th>
                                            <th>Periodic Cycle</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                  <tbody>
                                        @php $serialNumber = 1; @endphp

                                        @foreach($states as $state)
                                            @foreach($state['branches'] as $branch)
                                                <tr>
                                                    <td>{{ $serialNumber++ }}</td>
                                                    <td>{{ $state['state_name'] }}</td>
                                                    <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                    <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                    <td>{{ $branch['display_month'] ?? 'N/A' }}</td>
                                                    <td>
                                                        {{-- If this branch is in a direct download state (e.g., Haryana) --}}
                                                        @if(!empty($branch['direct_download']) && empty($branch['registered_urls']))
                                                            <a href="{{ route('nilGeneration.generate', [
                                                                    $branch['state_id'],
                                                                    $branch['branch_entity_id'],
                                                                    $branch['month'],
                                                                    $branch['year']
                                                                ]) }}" 
                                                                class="btn btn-success btn-sm">
                                                                 Download Zip
                                                            </a>

                                                        {{-- If PDFs exist → show Download ZIP + Generate Update --}}
                                                        @elseif(!empty($branch['registered_urls']))
                                                            <form method="POST" action="{{ route('nil.downloadZip') }}" style="display:inline-block;">
                                                                @csrf
                                                                <input type="hidden" name="state_name" value="{{ $state['state_name'] }}">
                                                                <input type="hidden" name="branch_name" value="{{ $branch['branch_name'] }}">
                                                                <input type="hidden" name="month_year" value="{{ $branch['display_month'] }}">
                                                                @foreach($branch['registered_urls'] as $url)
                                                                    <input type="hidden" name="urls[]" value="{{ $url }}">
                                                                @endforeach
                                                                <button type="submit" class="btn btn-success btn-sm">Download ZIP</button>
                                                            </form>

                                                            <a class="btn btn-primary btn-sm" 
                                                            href="{{ route('nilGeneration.generate', [
                                                                    $branch['state_id'],
                                                                    $branch['branch_entity_id'],
                                                                    $branch['month'],
                                                                    $branch['year']
                                                            ]) }}" 
                                                            style="margin-left: 5px;">
                                                            Generate Update
                                                            </a>

                                                        {{-- Otherwise → just show Generate --}}
                                                        @else
                                                            <a class="btn btn-primary btn-sm"
                                                            href="{{ route('nilGeneration.generate', [
                                                                    $branch['state_id'],
                                                                    $branch['branch_entity_id'],
                                                                    $branch['month'],
                                                                    $branch['year']
                                                            ]) }}">
                                                            Generate
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                        </tbody>

                                </table>
                            </div> {{-- /table-responsive --}}
                        </div> {{-- /card-body --}}
                    </div> {{-- /card --}}
                </div> {{-- /col --}}
            </div> {{-- /row --}}
        </div> {{-- /content-page --}}
    </div> {{-- /container-fluid --}}
</div> {{-- /wrapper --}}

{{-- CSS & JS --}}
{{-- Flatpickr CSS globally included; removed duplicate --}}
{{-- Flatpickr globally loaded; removed duplicate script --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>
<script src="{{ asset('assets/js/select-compines.js') }}"></script>
@include('states.select_state_wise_company_details')

{{-- DataTables --}}
@push('scripts')
<script>queueScript(function(){ /* auto-init */ });</script>
@endpush
