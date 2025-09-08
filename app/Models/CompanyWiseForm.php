<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyWiseForm extends Model
{
    protected $table = 'company_wise_form';
    protected $fillable = [
        'branch_id',
        'state_wise_form_id',
    ];

    public function branch()
    {
        return $this->belongsTo(CompanyBranch::class, 'branch_id', 'branch_entity_id');
    }

    public function stateWiseForm()
    {
        return $this->belongsTo(StateWiseForm::class, 'state_wise_form_id');
    }
}
