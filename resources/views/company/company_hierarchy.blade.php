<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Company Hierarchy</h4>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <div class="container mt-5">
                        @if (!empty($companies) && count($companies) > 0)
                            <!-- Row for Dropdowns (on a single line) -->
                            <div class="row">
                                <!-- Group Name Selector -->
                              <x-company_hierarchy_dropdown label="Group Name" name="company_id" :options="$companies" valueKey="company_id" displayKey="company_name" defaultOption="Select Group Name" />


                                <!-- Entities Name Selector -->
                               <x-company_hierarchy_dropdown label="Entities Name" name="company_entity_id" :options="$companies" valueKey="company_entity_id" displayKey="entity_name" defaultOption="Select Entity Name" />


                                <!-- Branch Name Selector -->
                               <x-company_hierarchy_dropdown label="Branch Name" name="company_branch_id" :options="$companies" valueKey="company_branch_id" displayKey="branch_name" defaultOption="Select Branch Name" />






                            </div>
                        @else
                            <p class="text-center">No company hierarchy data available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
