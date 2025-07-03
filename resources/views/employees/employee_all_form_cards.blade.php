   <div class="tab-content" id="myTab-4">
        <div class="tab-pane fade show active" id="profile-three" role="tabpanel" aria-labelledby="profile-tab-three">
            @foreach ($layouts as $layout)
                @if ($layout !== 'employees.employee_job_layouts')
                    @include($layout)
                @endif
            @endforeach
        </div>

        <div class="tab-pane fade" id="contact-three" role="tabpanel" aria-labelledby="contact-tab-three">
            @include('employees.employee_job_layouts')
        </div>
    </div>
<!-- 
    @include('employees.personal_form_modal_pop_up')
    @include('employees.contact_form_modal_pop_up') -->
