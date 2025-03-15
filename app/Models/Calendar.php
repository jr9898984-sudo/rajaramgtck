<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calendar extends Model
{
    use HasFactory;

    protected $table = 'calendar_data'; // Define table name explicitly

    protected $primaryKey = 'id'; // Not required unless primary key is different

    public $timestamps = true; // Set to false if you don't have created_at & updated_at

    protected $fillable = [
        'name_of_act',
        'type_of_act',
        'description',
        'form_name_number',
        'stateId', // Follow Laravel naming convention
        'activity_type',
        'frequency',
        'period',
        'due_date',
        'applicability',
        'payment_mode',
        'type',
        'remarks',
        'status'
    ];

    protected $casts = [
        'due_date' => 'date',
        'status' => 'integer',
    ];
}
