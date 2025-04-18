<div class="tab-content" id="myTabContent-4">

<div class="tab-pane fade active show" id="profile-three" role="tabpanel" aria-labelledby="profile-tab-three">
         @foreach ($layouts as $layouts)
                @include($layouts)
            @endforeach

        </div>

    </div>
    @include('employees.personal_form_modal_pop_up')
    @include('employees.contact_form_modal_pop_up')
