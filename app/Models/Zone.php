<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    use HasFactory;

    // Specify the fillable attributes
    protected $fillable = ['zone_name','is_active']; // Use zone_name assuming that's your intended field

    // Specify the primary key (if not 'id', but it's good for clarity)
    protected $primaryKey = 'id';

    // If your primary key is not auto-incrementing, set this property to false
    public $incrementing = true; // Adjust as needed

    // Define the relationship to State
    public function states()
    {
        return $this->hasMany(State::class, 'zone_id');
    }
}
