<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Religion extends Model
{
    use HasFactory;
    protected $table = 'religions';

    
    // Specify the primary key
    protected $primaryKey = 'id';

    protected $fillable = ['id', 'name','is_active'];

}
