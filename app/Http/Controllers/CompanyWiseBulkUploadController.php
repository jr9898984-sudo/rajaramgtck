<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyWiseBulkUploadController extends Controller
{
      protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function index(Request $request)
    {
      
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
        $state = $request->input('state');
        $branchSelect = $request->input('branch');
        
     
        $data['page'] = "CompanyWiseBulkUpload.company_wise_bulk_list";
        return view('admin-main-view')->with($data);
    }
}
