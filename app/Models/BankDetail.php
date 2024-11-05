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
        'emp_personal_details_id',
        'bank_doc_image_path',// Include this field to match the request data
        'is_active',
    ];

    // Validation rules for the model
    public static function rules($bank_id = null)
    {
        return [
            'bank_name' => 'required|string|max:100',
            'account_holder_name' => 'required|string|max:100',
            'bank_account_number' => 'required|string|max:20|unique:bank_detail,bank_account_number' . ($bank_id ? ','.$bank_id.',bank_id' : ''),
            'ifsc_code' => 'required|string|max:11',
            'emp_personal_details_id' => 'required|integer',
        ];
    }
}
