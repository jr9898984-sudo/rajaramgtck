<?php
namespace App\Http\Livewire\Maternity;

use Livewire\Attributes\Computed;
use Livewire\Component;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;

class MaternityPdfTable extends Component
{




    public $rows = [];
    public $states = [];
    public $companies = [];
    public $entities = [];
    public $branches = [];

    public $stateFilter = '';
    public $companyFilter = '';
    public $entityFilter = '';
    public $branchFilter = '';

    public $maternity;

    public $msg = "No Data ound";

    public function mount($maternity)
    {
        $this->maternity = $maternity;
        $this->prepareRows();
    }

    public function prepareRows()
    {
        $rows = collect();
        foreach ($this->maternity as $stateId => $companies) {
            foreach ($companies as $companyId => $entities) {
                foreach ($entities as $entityId => $branches) {
                    foreach ($branches as $branchId => $branch) {
                        // Group employees by month/year
                        $monthYearGroups = [];
                        foreach ($branch['employees'] as $employee) {
                            foreach ($employee['attendance'] as $att) {
                                if (isset($att['year']) && isset($att['month'])) {
                                    $key = $att['year'] . '-' . $att['month'];
                                    if (!isset($monthYearGroups[$key])) {
                                        $monthYearGroups[$key] = [
                                            'year' => $att['year'],
                                            'month' => $att['month'],
                                            'employees' => [],
                                            'has_pdf' => false,
                                            'pdf_url' => null,
                                        ];
                                    }
                                    $monthYearGroups[$key]['employees'][] = [
                                        'employee_id' => $employee['emp_company_id']  ?? '',
                                        'fullname' => $employee['employee_name'] ?? '',
                                    ];
                                    if (!$monthYearGroups[$key]['has_pdf'] && !empty($att['registered_url'])) {
                                        $monthYearGroups[$key]['has_pdf'] = true;
                                        $monthYearGroups[$key]['pdf_url'] = $att['registered_url'];
                                    }
                                }
                            }
                        }
                        foreach ($monthYearGroups as $group) {
                            $rows->push([
                                'state_id' => $stateId,
                                'state_name' => $branch['state_name'],
                                'company_name' => $branch['company_name'],
                                'company_id' => $branch['company_id'],
                                'entity_id' => $branch['entity_id'],
                                'branch_id' => $branchId,
                                'entity_name' => $branch['company_entity_name'],
                                'branch_name' => $branch['branch_name'],
                                'total_employees' => count($group['employees']),
                                'employees' => $group['employees'],
                                'has_pdf' => $group['has_pdf'],
                                'pdf_url' => $group['pdf_url'],
                                'year' => $group['year'],
                                'month' => $group['month'],
                            ]);
                        }
                    }
                }
            }
        }
        // Sort rows by year/month descending
        $sorted = $rows->sort(function ($a, $b) {
            $aVal = ((int) $a['year']) * 100 + (int) $a['month'];
            $bVal = ((int) $b['year']) * 100 + (int) $b['month'];
            return $bVal <=> $aVal;
        })->values();
        $this->rows = $sorted;
        $this->states = $sorted->pluck('state_name', 'state_id')->unique();
        //$this->stateFilter = $sorted->pluck('state_id')->unique();
        // The rest are now computed properties
    }

    public function updatedStateFilter($value)
    {
        Log::info('updatedStateFilter called', ['value' => $value, 'stateFilter' => $this->stateFilter]);
        $this->msg = "checking Data Foundssssss";
        $this->companyFilter = '';
        $this->entityFilter = '';
        $this->branchFilter = '';
    }

    public function updatedCompanyFilter($value)
    {
        Log::info('updatedCompanyFilter called', ['value' => $value, 'companyFilter' => $this->companyFilter]);
        $this->msg = "No Data Foundssssss";
        $this->entityFilter = '';
        $this->branchFilter = '';
    }

    public function updatedEntityFilter($value)
    {
        Log::info('updatedEntityFilter called', ['value' => $value, 'entityFilter' => $this->entityFilter]);
        $this->msg = "No Data Foundssssss";
        $this->branchFilter = '';
    }

    public function updatedBranchFilter($value)
    {
        Log::info('updatedBranchFilter called', ['value' => $value, 'branchFilter' => $this->branchFilter]);
        $this->msg = "No Data Foundssssss";
    }


    public function getFilteredRowsProperty()
    {
        $filtered = collect($this->rows);
        if ($this->stateFilter) {
            $filtered = $filtered->where('state_id', $this->stateFilter);
        }
        if ($this->companyFilter) {
            $filtered = $filtered->where('company_id', $this->companyFilter);
        }
        if ($this->entityFilter) {
            $filtered = $filtered->where('entity_id', $this->entityFilter);
        }
        if ($this->branchFilter) {
            $filtered = $filtered->where('branch_id', $this->branchFilter);
        }
        // Paginate the filtered results manually
        $perPage = 10;
        $page = request()->query('page', 1);
        $items = $filtered->values();
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $items->forPage($page, $perPage),
            $items->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        return $paginated;
    }


    // public function getFilteredStatesProperty()
    // {
    //     $this->msg = "No Data Foundssssss";
    //     $filtered = $this->rows;

    //     return $filtered->pluck('state_name', 'state_id')->unique();
    // }



    public function getFilteredCompaniesProperty()
    {
        $this->msg = "No Data Foundssssss";
        $filtered = collect($this->rows);
        if ($this->stateFilter) {
            $filtered = $filtered->where('state_id', $this->stateFilter);
        }
        // Return [company_id => company_name] for dropdown
        return $filtered->pluck('company_name', 'company_id')->unique();
    }

    public function getFilteredEntitiesProperty()
    {
        $filtered = collect($this->rows);
        if ($this->stateFilter) {
            $filtered = $filtered->where('state_id', $this->stateFilter);
        }
        if ($this->companyFilter) {
            $filtered = $filtered->where('company_id', $this->companyFilter);
        }
        return $filtered->pluck('entity_name', 'entity_id')->unique();
    }

    public function getFilteredBranchesProperty()
    {
        $filtered = collect($this->rows);
        if ($this->stateFilter) {
            $filtered = $filtered->where('state_id', $this->stateFilter);
        }
        if ($this->companyFilter) {
            $filtered = $filtered->where('company_id', $this->companyFilter);
        }
        if ($this->entityFilter) {
            $filtered = $filtered->where('entity_id', $this->entityFilter);
        }
        return $filtered->pluck('branch_name', 'branch_id')->unique();
    }



    public function render()
    {
        return view('livewire.maternity.maternity-pdf-table', [
            'filteredRows' => $this->filteredRows,
            'states' => $this->states,
            'stateFilter' => $this->stateFilter,
            'companyFilter' => $this->companyFilter,
            'entityFilter' => $this->entityFilter,
            'branchFilter' => $this->branchFilter,
        ]);
    }
}
