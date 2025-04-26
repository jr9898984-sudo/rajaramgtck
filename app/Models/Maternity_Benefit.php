<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maternity_Benefit extends Model
{
    //
    protected $table = 'maternity_benefit';

    protected $primaryKey = 'maternity_id';

    // Specify which attributes can be mass-assigned
    protected $fillable = ['employee_id','company_id','company_entity_id','branch_entity_id','maternity_start_date', 'maternity_end_date', 'days_of_laid_off', 'days_of_not_employed', 
    'discharge_date','women_notice_date','child_birth_date','proof_of_delivery_date','proof_illness_date','maternit_benefit_paid_date','subsequent_payment_date','bonus_date','wages_paid_date',
    'leave_granted_date','nominated_person_name','join_benefit_one_name','maternity_remarks','join_benefit_two_name','pregnancy_proof_date','pregnancy_proof_date','date_of_leave_granted', 'confinement_start_date',
    'confinement_end_date',
    'miscarriage_start_date',
    'miscarriage_end_date',
    // 'leave_rejected_date',
    // 'leave_sanctioned_date',
    'pre_natal_confinement_date',
    'miscarriage_leave_sanctioned_date',
    'miscarriage_leave_rejected_date',
    'confinement_leave_sanctioned_date',
    'confinement_leave_rejected_date',
    'illness_leave_sanctioned_date',
    'illness_leave_rejected_date',
    'miscarriage_leave_compensation_paid',
    'illness_leave_compensation_paid',
    'confinement_leave_compensation_paid',
    'post_natal_confinement_date',
    'branch_code',
    'women_died_date',
   'benefit_amount_paid',
   'subsequent_amount_paid',
   'bonus_paid',
   'illness_start_date',
   'wages_paid_sec_10',
   'wages_paid_sec_9',
    'illness_end_date'];
 
  
    // Company relationship
    public function company()
    {
        return $this->belongsTo(CompanyModel::class, 'company_id')->select('company_id', 'company_name');
    }

    // Company Entity relationship
    public function companyEntity()
    {
        return $this->belongsTo(CompanyEntity::class, 'company_entity_id')->select('company_entity_id', 'entity_name');
    }

    // Branch Entity relationship
    public function branchEntity()
    {
        return $this->belongsTo(BranchEntity::class, 'branch_entity_id')->select('branch_entity_id', 'branch_name');
    }


}

