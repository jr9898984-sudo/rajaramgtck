<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $table = 'states';

    protected $fillable = ['zone_id', 'state_name','is_active'];

    // Specify the primary key
    protected $primaryKey = 'id';

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');  // Specifying 'zone_id' as the foreign key
    }
    public function cities()
    {
        return $this->hasMany(City::class);
    }

    public function getStates(){
        return State::where('is_active', '1')->get(['id as state_id', 'state_name']);
    }

    public function getstatesByName($state_name){
        return State::where('is_active', '1')->whereLike('state_name',$state_name)->get(['id as state_id', 'state_name']);
    }
}
