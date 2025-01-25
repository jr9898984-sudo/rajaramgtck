<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $table = 'states';

    protected $fillable = ['zone_id', 'state_name','is_active'];

    // Specify the primary key
    protected $primaryKey = 'id';

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');  // Specifying 'zone_id' as the foreign key
    }
    public function cities()
    {
        return $this->hasMany(City::class);
    }

    public function getStates(){
        return State::where('is_active', '1')->get(['id as state_id', 'state_name']);
    }

    public function getstatesByName($state_name){
        return State::where('is_active', '1')->whereLike('state_name',$state_name)->get(['id as state_id', 'state_name']);
    }


    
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
        return $this->belongsTo(BranchEntity::class, 'branch_entity_id')->select('branch_entity_id', 'branch_name');
    }

}
