<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRegister;
use App\Models\StateWiseAllForms;
use App\Models\PayRegister;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\State;


use Illuminate\Support\Facades\DB;


class FormUController extends Controller
{
     protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

        public function formU(Request $request)
        {
            $data['page'] = "FormU.formU_list";

            // Fetch company/state hierarchy
            $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

            // Get filter inputs
            $companySelect = $request->input('company');
            $entitySelect  = $request->input('entity');
            $branchSelect  = $request->input('branch');
            $state_id      = $request->input('state');
            $month_data    = $request->input('month');

            $year = null;
            $month = null;

            // Parse month if provided
            if ($month_data) {
                $date  = Carbon::parse($month_data);
                $year  = $date->year;
                $month = $date->month;
            }

            // Query construction
            $query = DB::table('monthly_attendance_records')
                ->join('pay_register', function ($join) {
                    $join->on('pay_register.branch_entity_id', '=', 'monthly_attendance_records.branch_entity_id')
                        ->whereRaw('YEAR(pay_register.monthly_start_date) = YEAR(monthly_attendance_records.monthly_start_date)');
                })
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
                ->join('company', 'company.company_id', '=', 'company_branch.company_id')
                ->join('states', 'states.id', '=', 'company_branch.branch_state_id')

                // ✅ fixed alias
               ->leftJoin('pdf_registrations as pg', function ($join) {
                            $join->on('pg.branch_id', '=', 'company_branch.branch_entity_id')
                                ->whereRaw("YEAR(pg.formdate) = YEAR(pay_register.monthly_start_date)")
                                ->whereIn('pg.formtype', ['formu_tnfu', 'formU'])
                                ->where('pg.is_active', 1);
                        })

                ->where('monthly_attendance_records.is_active', 1)
                ->where('pay_register.is_active', 1)
                ->select(
                    'company.company_name',
                    'states.state_name',
                    'states.id as state_id',
                    'company_branch.branch_name',
                    'company_branch.branch_prefix',
                    'monthly_attendance_records.branch_entity_id',
                    DB::raw('YEAR(monthly_attendance_records.monthly_start_date) as attendance_year'),
                    DB::raw('YEAR(pay_register.monthly_start_date) as pay_register_year'),
                    'pg.registered_url',
                    'pg.update_record_date',
                    'pg.insert_record_date'
                )
                ->groupBy(
                    'states.state_name',
                    'states.id',
                    'company_branch.branch_name',
                    'company_branch.branch_prefix',
                    'monthly_attendance_records.branch_entity_id',
                    DB::raw('YEAR(monthly_attendance_records.monthly_start_date)'),
                    DB::raw('YEAR(pay_register.monthly_start_date)'),
                    'company.company_name',
                    'pg.registered_url',
                    'pg.update_record_date',
                    'pg.insert_record_date'
                )
                ->orderBy('states.state_name')
                ->orderBy('attendance_year', 'desc')
                ->orderBy('company_branch.branch_name');

            // Apply filters
            if ($branchSelect) {
                $query->where('company_branch.branch_entity_id', $branchSelect);
            }
            if ($state_id) {
                $query->where('company_branch.branch_state_id', $state_id);
            }
            if ($year) {
                $query->whereYear('monthly_attendance_records.monthly_start_date', $year);
            }

            // Get result
            $formu = $query->get();

            // Get unique state IDs
            $collectid = collect($formu->pluck('state_id'));

            // Get state-wise form U records
            $stateWiseForms = StateWiseAllForms::whereIn('state_id', $collectid)
                ->where('form_prefix', 'LIKE', '%FU%')
                ->select('state_id', 'form_prefix', 'form_name', 'function_url_name')
                ->get()
                ->groupBy('state_id');

            // Format data
            $data['FormuData'] = $formu->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms) {
                $stateForms = $stateWiseForms[$stateId] ?? collect();
                $firstForm  = $stateForms->first();

                return [
                    'state_id'   => $stateId,
                    'state_name' => $branches->first()->state_name,
                    'branches'   => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($firstForm) {
                        return $branchData->map(function ($formu) use ($firstForm) {
                            $form_name = isset($firstForm->form_name)
                                ? str_replace('Granary', $formu->company_name ?? '', $firstForm->form_name)
                                : '';

                            // ✅ fixed $workmen -> $formu
                            $allowRegisteredUrl = is_null($formu->insert_record_date) && is_null($formu->update_record_date);

                            return [
                                'form_prefix'      => $firstForm->form_prefix ?? null,
                                'form_name'        => !empty($form_name) ? $form_name : '',
                                'function_url_name'=> $firstForm->function_url_name ?? null,
                                'branch_entity_id' => $formu->branch_entity_id,
                                'branch_name'      => $formu->branch_name,
                                'company_name'     => $formu->company_name,
                                'branch_prefix'    => $formu->branch_prefix,
                                'year'             => $formu->attendance_year,
                                'state_id'         => $formu->state_id,
                                'state_name'       => $formu->state_name,
                                'registered_url'   => $allowRegisteredUrl
                                    ? ltrim(parse_url($formu->registered_url, PHP_URL_PATH), '/')
                                    : null,
                            ];
                        });
                    }),
                ];
            });



            return view('admin-main-view', $data);
        }

}    
    
