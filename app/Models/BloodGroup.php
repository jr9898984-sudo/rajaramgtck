<?php

namespace App\Models;
use Illuminate\Http\Tracker;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodGroup extends Model
{
    use HasFactory;

    // Specify the table name if it doesn't follow Laravel's convention
    protected $table = 'blood_group'; // Optional if the table name follows Laravel's naming convention

    // Specify the primary key if it's not 'id'
    protected $primaryKey = 'id'; // This is the default primary key, change if needed

    // Specify which attributes can be mass assigned
    protected $fillable = ['blood_group_name', 'is_active']; // Add any additional columns here

    // If the primary key is not an auto-incrementing integer, set this property
    public $incrementing = true; // Set to false if your primary key is not incrementing

    // If your primary key is not an integer type, set this property
    protected $keyType = 'int'; // Change to 'string' if your primary key is a string
}
