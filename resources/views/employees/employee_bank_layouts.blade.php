

<div class="row"> <!-- Start of row for layout -->
        <div class="col-md-6 col-sm-12"  style="margin-top: 20px ;"> <!-- Payment Information Card -->
        <div class="card">
            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                <strong >   <h2 >Bank Details</h2></strong>

                <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                    data-toggle="modal"
                    data-target="#editPaymentModal">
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
                        <div class="col-sm-12">
                            <blockquote class="blockquote">
                                <h5>
                                    Bank Document Uploaded      {{ isset($payment_data) && !empty($payment_data) ? 'Edit' : 'Add' }}                                                                        <i class="las la-check  text-success" style="font-size: 30px;"></i>
                                </h5>
                            </blockquote>

                            <div class="card-body image-thumb">
                                <div class="mb-4 text-center p-3 rounded iq-thumb"style="padding-left: 6px;right: 200px;margin-bottom: 4px;bottom: 30px;"  >
                                    <a href="{{ route('downloadBankFile', ['bank_account_number' => $payment_data['bank_account_number']]) }}" target= '_blank'>
                                    <img src="{{ $bank_img_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="Bank Image" />
                                    <h6>
                                            {{ 'bank_' . ($payment_data['bank_account_number'] ?? 'N/A') }}
                                        </h6>
                                    </a>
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
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
