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

        $branchSelect = $request->input('branch');

        /*
        |--------------------------------------------------------------------------
        | Collect ANY Form-U PDF
        |--------------------------------------------------------------------------
        */
        $latestPdf = DB::table('pdf_registrations as p')
            ->select('p.branch_id', 'p.registered_url')
            ->whereIn('p.formtype', ['formu_tnfu', 'formU'])
            ->where('p.is_active', 1);

        /*
        |--------------------------------------------------------------------------
        | Main Query (ONLY COMPLETED YEARS)
        |--------------------------------------------------------------------------
        */
        $formu = DB::table('pay_register as pr')
            ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'pr.branch_entity_id')
            ->join('company as c', 'c.company_id', '=', 'cb.company_id')
            ->join('states as s', 's.id', '=', 'cb.branch_state_id')

            ->leftJoinSub($latestPdf, 'pg', function ($join) {
                $join->on('pg.branch_id', '=', 'cb.branch_entity_id');
            })

            ->where('pr.is_active', 1)

            // ✅ Only completed years (exclude current year)
            ->whereYear('pr.monthly_start_date', '<', Carbon::now()->year)

            ->when($branchSelect, function ($q) use ($branchSelect) {
                $q->where('cb.branch_entity_id', $branchSelect);
            })

            ->select(
                'c.company_name',
                's.state_name',
                's.id as state_id',
                'cb.branch_name',
                'cb.branch_prefix',
                'pr.branch_entity_id',
                DB::raw('YEAR(pr.monthly_start_date) as attendance_year'),
                DB::raw('MAX(pg.registered_url) as registered_url')
            )

            ->groupBy(
                'c.company_name',
                's.state_name',
                's.id',
                'cb.branch_name',
                'cb.branch_prefix',
                'pr.branch_entity_id',
                DB::raw('YEAR(pr.monthly_start_date)')
            )

            ->orderByDesc('attendance_year')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Get states which support Form-U
        |--------------------------------------------------------------------------
        */
        $stateIds = $formu->pluck('state_id')->unique();

        $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
            ->where('form_prefix', 'LIKE', '%FU%')
            ->whereNotNull('form_prefix')
            ->select('state_id', 'form_prefix', 'form_name', 'function_url_name')
            ->get()
            ->groupBy('state_id');

        // Keep only states which have Form-U
        $formu = $formu->filter(function ($row) use ($stateWiseForms) {
            return isset($stateWiseForms[$row->state_id]);
        });

        /*
        |--------------------------------------------------------------------------
        | Final Formatting
        |--------------------------------------------------------------------------
        */
        $data['FormuData'] = $formu
            ->groupBy('state_id')
            ->map(function ($branches, $stateId) use ($stateWiseForms) {

                $firstForm = ($stateWiseForms[$stateId] ?? collect())->first();

                return [
                    'state_id'   => $stateId,
                    'state_name' => $branches->first()->state_name,

                    'branches' => $branches
                        ->groupBy('branch_entity_id')
                        ->map(function ($branchData) use ($firstForm) {

                            return $branchData->map(function ($formu) use ($firstForm) {

                                return [
                                    'form_prefix'       => $firstForm->form_prefix ?? null,
                                    'form_name'         => $firstForm->form_name ?? '',
                                    'function_url_name' => $firstForm->function_url_name ?? null,

                                    'branch_entity_id'  => $formu->branch_entity_id,
                                    'branch_name'       => $formu->branch_name,
                                    'company_name'      => $formu->company_name,
                                    'branch_prefix'     => $formu->branch_prefix,

                                    'year'              => $formu->attendance_year,
                                    'state_id'          => $formu->state_id,
                                    'state_name'        => $formu->state_name,

                                    'registered_url'    => $formu->registered_url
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

