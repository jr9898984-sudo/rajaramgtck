  <!-- Group Name Dropdown -->
  <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Group Names"
                                            name="companySelect"
                                            :options="$companies"
                                            valueKey="company_id"
                                            displayKey="company_name"
                                            defaultOption="Select Group Name"
                                            colSize="4"
                                            :oldName="old('company_id', $childLabour->company_id ?? '')" 
                                            :preselect="old('company_id', $_GET['companySelect'] ?? $childLabour->company_id ?? '')"
                                        />
                                    </div>

                                    <!-- Entity Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Entity Names"
                                            name="entitySelect"
                                            :options="[]"  
                                            valueKey="company_entity_id"
                                            displayKey="entity_name"
                                            defaultOption="Select Entity Name"
                                            :disabled="true"
                                            :oldName="old('company_entity_id', $childLabour->company_entity_id ?? '')" 
                                            :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $childLabour->company_entity_id ?? '')"
                                        />
                                    </div>

                                    <!-- Branch Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Branch Names"
                                            name="branchSelect"
                                            :options="[]"  
                                            valueKey="company_branch_id"
                                            displayKey="branch_name"
                                            defaultOption="Select Branch Name"
                                            :disabled="true"
                                            :oldName="old('company_branch_id', $childLabour->company_branch_id ?? '')" 
                                            :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $childLabour->company_branch_id ?? '')"
                                        />
                                    </div>