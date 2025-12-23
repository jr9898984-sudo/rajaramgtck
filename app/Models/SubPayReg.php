<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubPayReg extends Model
{
    use HasFactory;

    protected $table = 'sub_pay_reg';
    protected $primaryKey = 'id'; // Corrected to match your migration

    protected $fillable = [
        'employee_id',
        'pay_reg_id',
        'branch_entity_id',
        'BASIC',
        'DA_VDA',
        'H_R_A',
        'CONV',
        'LWF',
        'H_R_A_ARREARS',
        'MED_ALLOW',
        'ATTENDANCE_BONUS',
        'SPL_ALL',
        'OT',
        'NFH',
        'MATERNITY_BENEFIT',
        'OTHERS',
        'SUSBSITENCE_ALLOWANCE_IF_ANY',
        'EARNED_WAGES_TOTAL',
        'ESI',
        'PF',
        'PT',
        'TDS',
        'SOCIETY',
        'INSURANCE',
        'SAL_ADV',
        'SAL_ADV_DATE',
        'WAGES_ARREARS',
        'OT_ARREARS',
        'FINES',
        'DAMAGES_LOSS',
        'OTHER_DEDUCTION',
        'DEDUCTIONS_TOTAL',
        'NET_PAYABLE',
        'WAGE_DUE',
        'MODE_OF_PAYMENT_CASH_CHEQUE_NO',
        'UNPAID_LWF',
        'EARNED_CASHLESS_FORWARD',
        'DATE_OF_PAYMENT',
        'GRATUITY_NOMINY_NMAE',
        'GRATUITY_AMOUNT',
        'REMARKS',
        'is_active',
        'created_at',
        'updated_at',
        'comp_off_remuneration',
        'FINES_OFFENCE_DESCRIPTION',
        'FINES_OFFENCE_DATE',
        'FINES_IMPOSED_DATE',
        'FINES_REALISED_DATE',
        'DAMAGE_OFFENCE_DESCRIPTION',
        'DAMAGE_OFFENCE_DATE',
        'DAMAGE_IMPOSED_DATE',
        'DAMAGE_REALISED_DATE',
        'INSTALLMENTS',
        
    ];
}
