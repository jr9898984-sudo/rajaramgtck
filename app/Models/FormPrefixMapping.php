<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormPrefixMapping extends Model
{
    use HasFactory;

    protected $table = 'form_prefix_mappings'; 

    protected $primaryKey = 'id';

    protected $fillable = ['form_prefix', 'directory_name', 'is_active']; 
}
