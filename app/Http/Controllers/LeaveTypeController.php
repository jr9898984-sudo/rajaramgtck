<?php

namespace App\Http\Controllers;

use App\Models\LeaveTypes;
use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    /**
     * Display a listing of leave types.
     */
    public function index()
    {
        // $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        // // Retrieve active leave types with filters if applied
        // $query = LeaveTypes::with(['company', 'companyEntity', 'branchEntity'])
        //     ->where('is_active', 1);

        // if (request('branchSelect')) {
        //     $query->where('branch_entity_id', request('branchSelect'));
        // }

        $data['page'] = 'LeavePolicies.add_leave_type';

        return view('admin-main-view')->with($data);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    
}
