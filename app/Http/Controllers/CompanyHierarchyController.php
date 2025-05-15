<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CompanyHierarchyController extends Controller
{
    public function getCompanyHierarchy()
    {
        // Retrieve company, entity, and branch data from the database
        $data['companies'] = DB::table('company')
            ->join('company_entity', 'company.company_id', '=', 'company_entity.company_id','left')
            ->join('company_branch', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id','left')
            ->select(
                'company.company_id',
                'company_entity.company_entity_id',
                'company_branch.branch_entity_id',
                'company.is_active as company_isactive',  // Select is_active for company
                'company.company_name',
                'company_entity.entity_name',
                'company_branch.branch_name',
                'company_entity.is_active as entity_isactive',
                'company_branch.is_active as branch_isactive',
                'company_branch.branch_state_id'
            )
            ->where('company.is_active', 1)
            ->get()
            ->groupBy('company_id') // Group by company_id to structure the hierarchy
            ->map(function ($companyGroup) {
                // Access first item in the companyGroup (it's an array of items)
                $firstCompany = $companyGroup->first();

                return [
                    'company_id' => $firstCompany->company_id, // Access company_id correctly
                    'company_name' => $firstCompany->company_name, // Access company_name correctly
                    'company_isactive' => $firstCompany->company_isactive, // Add company is_active

                    'entities' => $companyGroup->groupBy('company_entity_id')->map(function ($entityGroup) {
                        // Access first item in the entityGroup (it's an array of items)
                        $firstEntity = $entityGroup->first();

                        return [
                            'company_entity_id' => $firstEntity->company_entity_id, // Access company_entity_id correctly
                            'entity_name' => $firstEntity->entity_name, // Access entity_name correctly
                            'entity_isactive' => $firstEntity->entity_isactive, // Add entity is_active

                            'branches' => $entityGroup->map(function ($branch) {
                                return [
                                    'company_branch_id' => $branch->branch_entity_id, // Access branch_entity_id correctly
                                    'branch_name' => $branch->branch_name, // Access branch_name correctly
                                    'branch_isactive' => $branch->branch_isactive, // Add branch is_active
                                    'branch_state_id'=>$branch->branch_state_id
                                ];
                            })->unique()->values()->toArray(), // Ensure unique branches
                        ];
                    })->values()->toArray(), // Return entities as an array
                ];
            })->values()->toArray(); // Return the final list of companies

        // Return the structured companies data
        return $data['companies']; // You can either return this directly or pass to a view
    }

    public function getStateWiseCompanyHierarchy()
    {
        $data['StatesData'] = DB::table('states')
            // Join company table with states, company_entity, and company_branch tables
            ->leftJoin('company', 'company.state_id', '=', 'states.id')
            ->leftJoin('company_entity', 'company.company_id', '=', 'company_entity.company_id')
            ->leftJoin('company_branch', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->select(
                'states.id', // Corrected the field name to match with the 'states' table
                'states.state_name', // Select state_name from the states table
                'company.company_id',
                'company_entity.company_entity_id',
                'company_branch.branch_entity_id',
                'company.is_active as company_isactive',
                'company.company_name',
                'company_entity.entity_name',
                'company_branch.branch_name',
                'company_entity.is_active as entity_isactive',
                'company_branch.is_active as branch_isactive'
            )
            ->where('states.is_active', 1) // Fix syntax here
            ->where('company.is_active', 1)
            ->get()
            ->groupBy('id') // Group by state_id to structure the hierarchy
            ->map(function ($stateGroup) {
                // Access first item in the stateGroup (it's an array of items)
                $firstState = $stateGroup->first();

                return [
                    'state_id' => $firstState->id,
                    'state_name' => $firstState->state_name,
                    'companies' => $stateGroup->groupBy('company_id')->map(function ($companyGroup) {
                        // Access first item in the companyGroup
                        $firstCompany = $companyGroup->first();

                        return [
                            'company_id' => $firstCompany->company_id,
                            'company_name' => $firstCompany->company_name,
                            'company_isactive' => $firstCompany->company_isactive,
                            'entities' => $companyGroup->groupBy('company_entity_id')->map(function ($entityGroup) {
                                // Access first item in the entityGroup
                                $firstEntity = $entityGroup->first();

                                return [
                                    'company_entity_id' => $firstEntity->company_entity_id,
                                    'entity_name' => $firstEntity->entity_name,
                                    'entity_isactive' => $firstEntity->entity_isactive,
                                    'branches' => $entityGroup->map(function ($branch) {
                                        return [
                                            'company_branch_id' => $branch->branch_entity_id,
                                            'branch_name' => $branch->branch_name,
                                            'branch_isactive' => $branch->branch_isactive,
                                            'state_name' => $branch->state_name, // Include state_name for each branch
                                        ];
                                    })->unique()->values()->toArray(),
                                ];
                            })->values()->toArray(),
                        ];
                    })->values()->toArray(),
                ];
            })->values()->toArray();

        return $data['StatesData']; // Corrected return statement
    }

    public function getZoneHierarchy()
{
    $data['ZoneData'] = DB::table('zones')
        ->join('states', 'zones.id', '=', 'states.zone_id')
        ->join('cityes', 'states.id', '=', 'cityes.state_id')
        ->select(
            'zones.id as zone_id',
            'zones.zone_name',
            'states.id as state_id',
            'states.state_name',
            'cityes.id as city_id',
            'cityes.city_name'
        )
        ->where('zones.is_active', 1)
        ->where('states.is_active', 1)
        ->where('cityes.is_active', 1)
        ->get()
        ->groupBy('zone_id')
        ->map(function ($zoneGroup) {
            $firstZone = $zoneGroup->first();

            return [
                'zone_id' => $firstZone->zone_id,
                'zone_name' => $firstZone->zone_name,
                'states' => $zoneGroup->groupBy('state_id')->map(function ($stateGroup) {
                    $firstState = $stateGroup->first();

                    return [
                        'state_id' => $firstState->state_id,
                        'state_name' => $firstState->state_name,
                        'cities' => $stateGroup->map(function ($city) {
                            return [
                                'city_id' => $city->city_id,
                                'city_name' => $city->city_name,
                            ];
                        })->unique()->values()->toArray(),
                    ];
                })->values()->toArray(),
            ];
        })->values()->toArray();
    return $data['ZoneData'];
}


public function getStateWiseForms()
{
    $data['StatesData'] = DB::table('states')
        ->leftJoin('state_wise_forms', 'state_wise_forms.state_id', '=', 'states.id')
        ->select(
            'states.id as state_id',
            'states.state_name',
            'state_wise_forms.id as state_wise_id',
            'state_wise_forms.form_name'
        )
        ->where('states.is_active', 1)
        ->where('state_wise_forms.is_active', 1)
        ->get()
        ->groupBy('state_id') // Group by state_id for hierarchical structure
        ->map(function ($stateGroup) {
            $firstState = $stateGroup->first(); // Get the first item in the group

            return [
                'state_id'   => $firstState->state_id,
                'state_name' => $firstState->state_name,
                'forms'      => $stateGroup->map(function ($form) {
                    return [
                        'form_id'   => $form->state_wise_id,
                        'form_name' => $form->form_name,
                    ];
                })->unique()->values()->toArray(),
            ];
        })->values()->toArray();

    return $data['StatesData']; // Return the structured data
}





}
