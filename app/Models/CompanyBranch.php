<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyBranch extends Model
{
    protected $table = 'company_branch';
    protected $primaryKey = 'branch_entity_id';
    protected $fillable = [
        'branch_name',
        'company_entity_id',
        // add other columns as needed
    ];

    public function entity()
    {
        return $this->belongsTo(CompanyEntity::class, 'company_entity_id', 'company_entity_id');
    }
}
