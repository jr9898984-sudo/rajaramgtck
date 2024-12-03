<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CompanyHierarchyController extends Controller
{
    public function getCompanyHierarchy()
    {
        // Retrieve company, entity, and branch data from the database
        $data['companies'] = DB::table('company')
            ->join('company_entity', 'company.company_id', '=', 'company_entity.company_id')
            ->join('company_branch', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->select(
                'company.company_id',
                'company_entity.company_entity_id',
                'company_branch.branch_entity_id',
                'company.company_name',
                'company_entity.entity_name',
                'company_branch.branch_name'
            )
            ->where('company.is_active', 1)
            ->where('company_entity.is_active', 1)
            ->where('company_branch.is_active', 1)
            ->get()
            ->groupBy('company_id') // Group by company_id to structure the hierarchy
            ->map(function ($companyGroup) {
                // Access first item in the companyGroup (it's an array of items)
                $firstCompany = $companyGroup->first(); 

                return [
                    'company_id' => $firstCompany->company_id, // Access company_id correctly
                    'company_name' => $firstCompany->company_name, // Access company_name correctly
                    'entities' => $companyGroup->groupBy('company_entity_id')->map(function ($entityGroup) {
                        // Access first item in the entityGroup (it's an array of items)
                        $firstEntity = $entityGroup->first(); 

                        return [
                            'company_entity_id' => $firstEntity->company_entity_id, // Access company_entity_id correctly
                            'entity_name' => $firstEntity->entity_name, // Access entity_name correctly
                            'branches' => $entityGroup->map(function ($branch) {
                                return [
                                    'company_branch_id' => $branch->branch_entity_id, // Access branch_entity_id correctly
                                    'branch_name' => $branch->branch_name, // Access branch_name correctly
                                ];
                            })->unique()->values()->toArray(), // Ensure unique branches
                        ];
                    })->values()->toArray(), // Return entities as an array
                ];
            })->values()->toArray(); // Return the final list of companies

        // Pass the structured companies data to the view
        $data['page'] = "company.company_hierarchy"; // Specify the page to be loaded in the view
        return view('admin-main-view')->with($data); // Return the view with the data
    }
}
