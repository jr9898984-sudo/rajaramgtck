<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxBenefits extends Model
{
    //
    public $timestamps = true;
    protected $table = 'tax_benefits';
    protected $primaryKey = 'tax_id	';
    protected $fillable = ['company_id ', 'tax_name', 'rate', 'is_active'];
   
    public function company()
    {
        // Ensure that we are selecting the 'company_name' along with the id
        return $this->belongsTo(CompanyModel::class, 'company_id')->select('company_id', 'company_name');
    }
}
