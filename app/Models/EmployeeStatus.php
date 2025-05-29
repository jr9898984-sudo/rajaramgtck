<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeStatus extends Model
{

    protected $table = 'employee_status';

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'employee_status_id';

    // Disable timestamps if not needed (optional)
    public $timestamps = true;
    
    // Specify fillable attributes
    protected $fillable = [
        'branch_entity_id',
        'branch_code',
        'employee_id',
        'compensation_amount',
        'employee_status',
        'employee_status_date',
        'is_active'
    ];
    public function company()
    {
        // Ensure that we are selecting the 'company_name' along with the id
        return $this->belongsTo(CompanyModel::class, 'company_id')->select('company_id', 'company_name');
    }

    // Company Entity relationship
    public function companyEntity()
    {
        // Select 'company_entity_name' along with the id
        return $this->belongsTo(CompanyEntity::class, 'company_entity_id')->select('company_entity_id', 'entity_name');
    }

    // Branch Entity relationship
    public function branchEntity()
    {
        // Select 'branch_entity_name' along with the id
        return $this->belongsTo(BranchEntity::class, 'branch_entity_id')->select('branch_entity_id', 'branch_name','branch_prefix');
    }


        public function scopeActive($query)
        {
            return $query->where('is_active', 1);
        }


        public static function findActiveStatus(array $data)
        {
            $query = self::query();

            if (!empty($data['branch_entity_id'])) {
                $query->where('branch_entity_id', $data['branch_entity_id']);
            }

            if (!empty($data['employee_id'])) {
                $query->where('employee_id', $data['employee_id']);
            }

            if (!empty($data['employee_status_date'])) {
                $query->whereDate('employee_status_date', $data['employee_status_date']);
            }

            $query->where('is_active', 1);

            return $query->first(); // or ->get() if needed
        }


}
