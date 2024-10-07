<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Zone extends Model
{
    use HasFactory; 

    protected $fillable = ['zone_id', 'state_name'];

    // Specify the primary key
    protected $primaryKey = 'id';

    public function states()
    {
        return $this->hasMany(State::class);
    }
}
