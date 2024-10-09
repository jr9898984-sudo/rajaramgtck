<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankDetail extends Model
{
    use HasFactory;

    // The table associated with the model
    protected $table = 'bank_detail';

    // The primary key associated with the table
    protected $primaryKey = 'bank_id';

    // Indicates if the model should be timestamped.
    public $timestamps = true;

    // The attributes that are mass assignable
    protected $fillable = [
        'bank_name',
        'account_holder_name',
        'bank_account_number',
        'ifsc_code',
    ];

    // Validation rules for the model
    public static function rules()
    {
        return [
            'bank_name' => 'nullable|string|max:255',
            'account_holder_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255|unique:bank_detail,bank_account_number',
            'ifsc_code' => 'nullable|string|max:255',
        ];
    }
}
