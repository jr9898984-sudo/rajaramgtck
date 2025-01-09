<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maternity_Benefit extends Model
{
    //
    protected $table = 'maternity_benefit';

    protected $primaryKey = 'maternity_id';

    // Specify which attributes can be mass-assigned
    protected $fillable = ['employee_id','company_id','company_entity_id','company_branch_id','maternity_start_date', 'maternity_end_date', 'days_of_laid_off', 'days_of_not_employed', 
    'discharge_date','women_notice_date','child_birth_date','proof_of_delivery_date','proof_illness_date','maternit_benefit_paid_date','subsequent_payment_date','bonus_date','wages_paid_date',
    'leave_granted_date','nominated_person_name','join_benefit_one_name','maternity_remarks','join_benefit_two_name','pregnancy_proof_date','pregnancy_proof_date','date_of_leave_granted'];
    // Maternity_Benefit.php
public function companyEntity()
{
    return $this->belongsTo(CompanyEntity::class, 'company_entity_id');
}

public function companyBranch()
{
    return $this->belongsTo(BranchEntity::class, 'company_branch_id');
}

}

