<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class City extends Model
{
    use HasFactory;
 
    // Specify the table name
    protected $table = 'cityes'; // This is correct

    protected $fillable = ['state_id', 'city_name','is_active'];
    protected $primaryKey = 'id';

    public function state() 
    {
        return $this->belongsTo(State::class);
    }
    public function getCities(){

        return City:: where('is_active', '1')->get(['id as city_id','city_name']);
    }
    public function getcitiesByName($city_name){
        return City::where('is_active', '1')->whereLike('city_name',$city_name)->get(['id as city_id', 'city_name']);
    }
}

