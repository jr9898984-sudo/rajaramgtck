<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use App\Models\StateWiseAllForms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PDF;

class CompanyWiseBulkUploadController extends Controller
{
    protected $CompanyHierarchyController;
    protected $AllPdfGenrationForms;

    // Constructor for injecting dependencies
    public function __construct(CompanyHierarchyController $CompanyHierarchyController, AllPdfGenrationForms $AllPdfGenrationForms)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->AllPdfGenrationForms = $AllPdfGenrationForms;
    }

    public function index(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
    
        $query = DB::table('attendance_register as ag')
            ->join('company_branch as eb', 'ag.branch_entity_id', '=', 'eb.branch_entity_id')
            ->join('company_entity as ce', 'eb.company_entity_id', '=', 'ce.company_entity_id')
            ->join('company as c', 'ce.company_id', '=', 'c.company_id')
            ->leftJoin('states', 'eb.branch_state_id', '=', 'states.id')
            ->where('ag.is_active', 1)
            ->select(
                'ag.monthly_start_date',
                'eb.branch_entity_id',
                'eb.branch_name',
                'c.company_name',
                'ag.branch_entity_id',
                'ce.company_id', 
                 'eb.company_entity_id',
                 'ce.entity_name',
                 'states.id',
                'states.state_name'
            )
            ->groupBy(
                'ag.monthly_start_date',
                'eb.branch_entity_id',
                'eb.branch_name',
                'c.company_name',
                'ce.entity_name',
                'states.id',
                'states.state_name'
            )
            ->orderBy('ag.monthly_start_date', 'asc');
    
        $data['attendance'] = $query->get();
       $data['page'] = "CompanyWiseBulkUpload.company_wise_bulk_list";
    
        return view('admin-main-view')->with($data);
    }
    
}
