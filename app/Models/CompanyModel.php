<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyModel extends Model
{
    use HasFactory;
    protected $table = 'company';

    protected $fillable = [
        'company_name',
        'company_address',
        'prefix',
        'is_active',
        'state_id',
        'city_id',
        'pincode'

    ];

    protected $primaryKey = "company_id";


    public function insertCompany($request)
    {
        $company = CompanyModel::create([
            'company_name' => $request->name, # declared as fillable on Product model
            'created_at' => now(),
            'updated_at' => now(),

        ]);
    }
    public function entities()
    {
        return $this->hasMany(CompanyEntity::class, foreignKey: 'company_id'); // Adjust if your foreign key is different
    }

    public function state()
    {
        return $this->belongsTo(State::class,'state_id','id');
    }

    public function city()
    {
        return $this->belongsTo(City::class,'city_id');
    }
}
