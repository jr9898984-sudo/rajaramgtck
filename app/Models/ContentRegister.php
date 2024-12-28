<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentRegister extends Model
{
    //
    public $timestamps = true;
    protected $table = 'content_register';
    protected $primaryKey = 'id';
    protected $fillable = ['page_name', 'header_details','is_active'];


}
