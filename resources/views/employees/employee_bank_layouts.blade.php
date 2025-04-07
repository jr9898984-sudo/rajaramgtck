

<div class="row"> <!-- Start of row for layout -->
<div class="overlay" id="overlay">
        <div class="iframe-container">
            <button class="close-btn" onclick="closeIframe()">✖ Close</button>
            <iframe id="iframe" src=""></iframe>
        </div>
    </div>
        <div class="col-md-6 col-sm-12"  style="margin-top: 20px ;"> <!-- Payment Information Card -->
        <div class="card">
            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                <strong >   <h2 >Bank Details</h2></strong>

                <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                    data-toggle="modal"
                    data-target="#editBankModal">
                    {{ isset($payment_data) && !empty($payment_data) ? 'Edit' : 'Add' }}
                </a>
            </div>
            <div class="card-body">
                @if(isset($payment_data) && !empty($payment_data))
                    <div class="row">
                        <div class="col-sm-6">
                            <blockquote class="blockquote">

                            <h5>Bank Name</h5>
                            </blockquote>
                            <p>{{ $payment_data['bank_name'] ?? 'N/A' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <blockquote class="blockquote">
                                <h5>Account Holder Name</h5>
                            </blockquote>
                            <p>{{ $payment_data['account_holder_name'] ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-sm-6">
                            <blockquote class="blockquote">
                                <h5>Bank Account Number</h5>
                            </blockquote>
                            <p>{{ $payment_data['bank_account_number'] ?? 'N/A' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <blockquote class="blockquote">
                                <h5>IFSC Code</h5>
                            </blockquote>
                            <p>{{ $payment_data['ifsc_code'] ?? 'N/A' }}</p>
                        </div>


                    </div>


                    <div class="row mt-2">
                    <div class="col-sm-6">
                    <blockquote class="blockquote">
                    <h5>
                            Bank Document Uploaded
                        
                        </h5>

                    </blockquote>

                    <div class="card-body image-thumb">
                        <div class="mb-4 rounded iq-thumb" style="padding-left: 6px; margin-bottom: 4px;">
                        @php
                                                $specialFields = [
                                                    "Bank" => ['label' => 'bank Number','field' => 'bank_account_number','file_label' => 'BANK FILE'],
                                                ];
                                                $defaultImage = asset('assets/images/layouts/page-7/nofiles.png');

                                            @endphp

                                            @foreach ($specialFields as $fileKey => $field)
                                                @php
                                                    $fieldValue = isset($payment_data) && !empty($payment_data->{$field['field']}) ? $payment_data->{$field['field']} : '';
                                                    $fileData = $latestFiles[$fileKey] ?? null;
                                                    $fileUrl = $fileData['url'] ?? null;
                                                    $imagePath = $fileData['imageurlpath'] ?? null;
                                                    $fileName = $fileUrl ? $field['file_label'] : 'No ' . $field['file_label'];
                                                    $dateValue = isset($field['date_field']) && isset($payment_data) && !empty($payment_data->{$field['date_field']}) ? $payment_data->{$field['date_field']} : '';
                                                @endphp
                                                    @if ($fileUrl)
                                                            <div onclick="getS3FileUrl('{{ $fileUrl }}')">
                                                                @if ($imagePath)
                                                                    <img src="{{ $imagePath }}" class="img-fluid" alt="{{ $field['file_label'] }}" style="width: 70px; height: 50px; padding-left: 25px;">
                                                                    <h6>Bank Document</h6>
                                                                @endif
                                                            </div>
                                                            @else
                                                <img src="{{ $defaultImage }}" class="img-fluid" alt="No Bank Document" style="width: 80px; height: 70px;"/>
                                                <h6>No Document</h6>
                                            @endif
                                    @endforeach

                            
                        </div>
                    </div>
                </div>
                </div>
                @else
                    <p>No Bank information available.</p>
                @endif
            </div>
        </div>
    </div>
    <div id="loader" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    <img src="{{ asset('path_to_loader_image.gif') }}" alt="Loading..." />
</div>
    <!-- Modal for Editing Bank Information -->
<div class="modal fade" id="editBankModal" tabindex="-1" role="dialog" aria-labelledby="editBankModalLabel" aria-hidden="true">
    
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editBankModalLabel">
                    {{ isset($payment_data['bank_id']) ? 'Edit Bank Information' : 'Add Bank Information' }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="paymentForm" method="POST" action="{{ isset($payment_data['bank_id']) ? route('storeBankInfo', $payment_data['bank_id']) : route('storeBankInfo') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">

                <div class="modal-body">
                <div class="row">
                    <div class="form-floating col-md-6 mb-3">
                        <input type="text" class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" placeholder="Enter Bank Name" value="{{ isset($payment_data['bank_name']) ? $payment_data['bank_name'] : '' }}" required>
                        <label for="bank_name" class="ps-4">Bank Name<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Please provide Bank Name.</div>
                    </div>
                    
                    <div class="form-floating col-md-6 mb-3">
                        <input type="text" class="form-control @error('account_holder_name') is-invalid @enderror" id="account_holder_name" name="account_holder_name" placeholder="Enter Account Holder Name" value="{{ isset($payment_data['account_holder_name']) ? $payment_data['account_holder_name'] : '' }}" required>
                        <label for="account_holder_name" class="ps-4">A/C Holder Name<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Please provide Account Holder Name.</div>
                    </div>
                    
                    <div class="form-floating col-md-6 mb-3">
                        <input type="tel" class="form-control @error('bank_account_number') is-invalid @enderror" id="bank_account_number" name="bank_account_number" placeholder="Enter Account Number" maxlength="18" minlength="10" value="{{ isset($payment_data['bank_account_number']) ? $payment_data['bank_account_number'] : '' }}" required>
                        <label for="bank_account_number" class="ps-4">Bank A/C Number<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Please provide a 10 to 18 digits Account Number.</div>
                        <div id="accountError" class="text-dark" style="display: none;">Invalid Account number format. Account Number should be min 9 to max 18 digits.</div>
                    </div>

                    <div class="form-floating col-md-6 mb-3">
                        <input type="text" class="form-control @error('ifsc_code_input') is-invalid @enderror" id="ifsc_code_input" name="ifsc_code" placeholder="Enter IFSC Code" maxlength="11" value="{{ isset($payment_data['ifsc_code']) ? $payment_data['ifsc_code'] : '' }}" pattern="[A-Z]{4}0[0-9]{6}" required>
                        <label for="ifsc_code_input" class="ps-4">IFSC Code<span class="requiredClass">*</span></label>
                        <div class="invalid-feedback">Please provide a valid IFSC Code.</div>
                    </div>

                    <div class="form-floating col-md-6 mb-3">
                        <input type="file" class="form-control-file @error('bank_file') is-invalid @enderror" id="bank_file" name="bank_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <div class="invalid-feedback">Please upload a valid document.</div>
                    </div>

                    @if(isset($payment_data['bank_id']))
                                <div class="form-group col-md-6" style="height: 200px; bottom: 20px;">
                                    <div class="card-body image-thumb">
                                        <label class="text-center" class="ps-4" style="margin-left: 60px;">
                                            Bank Document Uploaded 
                                            @isset($fileUrl)
                                                <!-- Display green check icon when $fileUrl is set -->
                                                <i class="las la-check text-success" style="font-size: 40px;"></i>
                                            @else
                                                <!-- Display red times icon when $fileUrl is not set -->
                                                <i class="las la-times text-danger" style="font-size: 40px;"></i>
                                            @endisset


                                        </label>

                                        <div class="text-center p-3 rounded iq-thumb">
                                        @php
                                                $specialFields = [
                                                    "Bank" => ['label' => 'bank Number','field' => 'bank_account_number','file_label' => 'BANK FILE'],
                                                ];
                                                $defaultImage = asset('assets/images/layouts/page-7/nofiles.png');

                                            @endphp

                                            @foreach ($specialFields as $fileKey => $field)
                                                @php
                                                    $fieldValue = isset($payment_data) && !empty($payment_data->{$field['field']}) ? $payment_data->{$field['field']} : '';
                                                    $fileData = $latestFiles[$fileKey] ?? null;
                                                    $fileUrl = $fileData['url'] ?? null;
                                                    $imagePath = $fileData['imageurlpath'] ?? null;
                                                    $fileName = $fileUrl ? $field['file_label'] : 'No ' . $field['file_label'];
                                                    $dateValue = isset($field['date_field']) && isset($payment_data) && !empty($payment_data->{$field['date_field']}) ? $payment_data->{$field['date_field']} : '';
                                                @endphp
                                                    @if ($fileUrl)
                                                            <div onclick="getS3FileUrl('{{ $fileUrl }}')">
                                                                @if ($imagePath)
                                                                    <img src="{{ $imagePath }}" class="img-fluid" alt="{{ $field['file_label'] }}" style="width: 50px; height: auto;">
                                                                    <h6>Bank Document</h6>
                                                                @endif
                                                            </div>
                                                            @else
                                                <img src="{{ $defaultImage }}" class="img-fluid" alt="No Bank Document" style="width: 80px; height: 70px;"/>
                                                <h6>No Document</h6>
                                            @endif
                                    @endforeach

                                    </div>
                                </div>
                            </div>


                @endif
                </div>


                <div class="form-group text-center">
                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitPaymentBtn">
                        {{ isset($payment_data['bank_id']) ? 'Update' : 'Submit' }}
                    </button>
                    <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                </div>
                </div>

            </form>
        </div>
    </div>
    <div class="overlay" id="overlay">
        <div class="iframe-container">
            <button class="close-btn" onclick="closeIframe()">✖ Close</button>
            <iframe id="iframe" src=""></iframe>
        </div>
    </div>
</div>



    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>


    <script>
    $(document).ready(function() {
        // Display modal with appropriate title
        $('#editBankModal').on('show.bs.modal', function (event) {
            var modalTitle = '{{ isset($address_data["address_id"]) ? "Edit Bank Details" : "Add Bank Details" }}';
            $(this).find('.modal-title').text(modalTitle);
        });
    });
    
</script>

<style>

#overlay {
    position: fixed; /* or absolute */
    z-index: 1060; /* Higher than Bootstrap's modal z-index */
    /* Add other styling as needed */
}

    </style>