<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tracker extends Model
{
    use HasFactory;

    // Specify the table name if it's not the plural form of the model
    protected $table = 'trackers';

    // Define the fillable attributes
    protected $fillable = [
        'action',      // e.g., 'add', 'delete', 'update'
        'model',       // Model name, e.g., 'Company', 'Branch'
        'record_id',   // ID of the record in the respective table
        'user_id',     // ID of the user performing the action
        'details',     // Additional details (e.g., changed fields)
    ];

    // Optional: Define a relationship with the User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
