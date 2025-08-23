<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyType extends Model
{
    use HasFactory;

    protected $table = 'company_types';

    // Specify the custom primary key
    protected $primaryKey = 'company_type_id';


    // Define the fillable fields
    protected $fillable = [
        'company_type_name',
        'is_active',
        'managing_person_title',
        'minimum_required_person'
    ];

    // Optionally, disable auto-incrementing if needed
    public $incrementing = true;
    public $timestamps = false;
    // Specify the type of the primary key if it's not an integer
    protected $keyType = 'int';

    // Optional: Define relationships if you need (e.g., relationship with User)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
