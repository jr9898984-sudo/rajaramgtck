
   <!-- Modal for Editing Identity Information -->
   <div class="modal fade" id="editIdentityModal" tabindex="-1" role="dialog" aria-labelledby="editIdentityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editIdentityModalLabel">
                        {{ isset($identity_data['idef_id']) ? 'Edit Identity Information' : 'Add Identity Information' }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="identityForm" method="POST" action="{{ isset($identity_data['idef_id']) ? route('storeIdentityInfo', $identity_data['idef_id']) : route('storeIdentityInfo') }}" enctype="multipart/form-data" novalidate onsubmit="handleFormSubmission(event)">
                        @csrf
                        <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">
                        <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">

                        <div class="modal-body">
                            <div class="form-row">
                              

                                    <!-- Aadhaar Section -->
                                    
                                        <div class="form-group col-md-12">
                                            <label for="aadhaar_card_number">Aadhaar Number<span class="requiredClass">*</span></label>
                                            <input type="text" class="form-control @error('aadhaar_card_number') is-invalid @enderror" id="aadhaar_card_number" name="aadhaar_card_number" placeholder="Enter Aadhaar Card Number"
                                                value="{{ isset($identity_data) ? $identity_data->aadhaar_card_number : old('aadhaar_card_number') }}" minlength="14" maxlength="14">
                                                <div class="invalid-feedback">Please provide 12 digits aadhar Number.</div>
                                        </div>
                                                                       
                                        <div class="form-group col-md-12">
                                            <label for="aadhaar_edit_file">Upload Aadhaar Document (PDF/DOC/Images, Max: 2MB)<span class="requiredClass">*</span></label>
                                            <input type="file" class="form-control-file" id="aadhaar_edit_file" name="aadhaar_edit_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        </div>
                                    
                                    <!-- PAN Section -->
                                    
                                        <div class="form-group col-md-12">
                                            <label for="pan_card_number">PAN Number<span class="requiredClass">*</span></label>
                                            <input type="text" class="form-control @error('pan_card_number') is-invalid @enderror" id="pan_card_number" name="pan_card_number" placeholder="Enter PAN Card Number"
                                                minlength="10" maxlength="10" value="{{ isset($identity_data) ? $identity_data->pan_card_number : old('pan_card_number') }}" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}">
                                                <div class="invalid-feedback">Please provide pan Number this formate ABCDE1234F.</div>
                                        </div>
                                  

                                    
                                        <div class="form-group col-md-12">
                                            <label for="pan_edit_file">Upload PAN Document (PDF/DOC/Images, Max: 2MB)<span class="requiredClass">*</span></label>
                                            <input type="file" class="form-control-file" id="pan_edit_file" name="pan_edit_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        </div>
                             

                                    <!-- Display Aadhaar Document Icon if it exists -->
                                    <div class="form-group col-md-6">
                                        <div class="card-body image-thumb">
                                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                                @if(isset($identity_data['aadhaar_card_number']) && !empty($identity_data['aadhaar_card_number']))
                                                    <a href="{{ route('downloadAadhaarFile', ['aadhaar_card_number' => $identity_data['aadhaar_card_number']]) }}" target="_blank">
                                                    <img src="{{ $aadhaar_image_path  ?? '../assets/images/layouts/page-7/default.png' }}"/>
                                                    <h5 class="mt-2">{{ 'aadhaar_' . $identity_data['aadhaar_card_number'] }}</h5>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Display PAN Document Icon if it exists -->
                                    <div class="form-group col-md-6">
                                        <div class="card-body image-thumb">
                                            <div class="mb-4 text-center p-3 rounded iq-thumb">
                                                @if(isset($identity_data['pan_card_number']) && !empty($identity_data['pan_card_number']))
                                                    <a href="{{ route('downloadPanCardFile', ['pan_card_number' => $identity_data['pan_card_number']]) }}" target="_blank">
                                                    <img src="{{ $pan_image_path ?? '../assets/images/layouts/page-7/default.png' }}" class="img-fluid" alt="PAN Image" />
                                                        <h5 class="mt-2">{{ 'pan_' . $identity_data['pan_card_number'] }}</h5>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                               

                              
                            </div>                         
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitPaymentBtn">
                                    {{ isset($identity_data['idef_id']) ? 'Update' : 'Submit' }}
                                </button>
                            <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>

            </div>
        </div>
    </div>


<!-- Modal -->
 
