<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $table = 'states';

    protected $primaryKey = 'id';

    protected $fillable = ['zone_id', 'state_name', 'is_active'];

    /**
     * Relationship with Zone
     */
    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }

    /**
     * Relationship with Cities
     */
    public function cities()
    {
        return $this->hasMany(City::class, 'state_id');
    }

    /**
     * Get all active states
     */
    public static function getStates()
    {
        return self::where('is_active', 1)->get(['id as state_id', 'state_name']);
    }

    /**
     * Get states by name (using 'like' query)
     */
    public static function getStatesByName($state_name)
    {
        return self::where('is_active', 1)
                   ->where('state_name', 'LIKE', "%{$state_name}%")
                   ->get(['id as state_id', 'state_name']);
    }

    /**
     * Relationship with Company
     */
    public function company()
    {
        return $this->belongsTo(CompanyModel::class, 'company_id')
                    ->select(['company_id', 'company_name']);
    }

    /**
     * Relationship with Company Entity
     */
    public function companyEntity()
    {
        return $this->belongsTo(CompanyEntity::class, 'company_entity_id')
                    ->select(['company_entity_id', 'entity_name']);
    }

    /**
     * Relationship with StateWiseAllForms (State has many forms)
     */


    /**
     * Relationship with BranchEntity
     */
    public function branchEntity()
    {
        return $this->belongsTo(BranchEntity::class, 'branch_entity_id')
                    ->select(['branch_entity_id', 'branch_name']);
    }
}
