<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyWiseRegister extends Model
{
    protected $table = 'company_wise_register';
    protected $fillable = [
        'branch_id',
        'state_wise_register_option_id',
    ];

    public function branch()
    {
        return $this->belongsTo(CompanyBranch::class, 'branch_id', 'branch_entity_id');
    }

    public function stateWiseRegisterOption()
    {
        return $this->belongsTo(StateWiseRegisterOption::class, 'state_wise_register_option_id');
    }
}
