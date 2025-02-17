<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractorLabour extends Model
{
    use HasFactory;

    // Define the table name
    protected $table = 'contract_labour';

    // Define the primary key
    protected $primaryKey = 'contract_labour_id';

    // Allow mass assignment for these fields
    protected $fillable = [
        'company_id',
        'company_entity_id',
        'branch_entity_id',
        'contract_labour_name',
        'contract_labour_address',
        'contract_start_date',
        'contract_end_date',
        'nature_of_work',
        'no_of_contract_workmen_employed',
        'no_of_days_worked',
        'no_of_mandays_worked',
        'is_active'
    ];

    // If your primary key is not an auto-incrementing integer
    public $incrementing = true;

    // If your primary key is not an integer, specify its type
    protected $keyType = 'int';

    // Enable or disable timestamps
    public $timestamps = true;
}
