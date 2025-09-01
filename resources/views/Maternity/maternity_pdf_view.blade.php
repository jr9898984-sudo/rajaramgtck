<div class="wrapper">
    <div class="container-fluid px-4">
        <div class="overlay" id="overlay" style="display: none;">
            <div class="iframe-container">
                <button class="close-btn btn btn-danger" onclick="closeIframe()">✖ Close</button>
                <iframe id="iframe" src="" width="100%" height="100%" frameborder="0"></iframe>
            </div>
        </div>
         <div class="content-page">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif


                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


        <h1>Maternity PDF View</h1>
        <livewire:Maternity.MaternityPdfTable :maternity="$maternity" />
        </div>
    </div>
</div>
