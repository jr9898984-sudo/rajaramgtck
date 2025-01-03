<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">{{ isset($edit) ? "Edit User" : "Add New user" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                    
                                    <form id="leaveForm"  action="{{ isset($greetingmails) ? route('emails.storeOrUpdate', $greetingmails->id) : route('emails.storeOrUpdate') }}" method="POST" novalidate>
                                    @csrf
                                    <div class="row">
                                            
                                            <div class="form-group col-md-6">
                                                <label for="mails">Email:</label>
                                                <input type="email" class="form-control @error('mails') is-invalid @enderror" id="mails" name="mails"
                                                    placeholder="Email">
                                            </div>

                                            
                                            <div class="form-group col-md-6"><br>
                                                <button type="submit" class="btn btn-primary mt-3">Add mails</button> 
                                            </div>
                                    </div>
                                </form>

                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <h4>Saved Emails</h4>
                                        <form id="emailCheckboxForm" action="{{ route('emails.shootmails') }}" method="POST">
                                            @csrf
                                                
                                                <div class="table-responsive">
                                                    <table id="user-list-table" class="table table-striped table-bordered mt-4"
                                                        role="grid" aria-describedby="user-list-page-info">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">S.No</th>
                                                                <th scope="col">Emails</th>
                                                                <th scope="col">Checkbox</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php $i = 1; ?>
                                                            @foreach($savedEmails as $mail)
                                                                <tr>
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>{{ $mail->mails }}</td>
                                                                    <td>
                                                                        <input type="checkbox" name="selected_emails[]" value="{{ $mail->mails }}" id="email_{{ $mail->mails }}" checked>
                                                                    </td>
                                                                    
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-primary mt-2">Send Mails</button>
                                                </div>                                        
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
