<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GreetingMailModel extends Model
{
    protected $table = 'greeting_mails';

    protected $primaryKey = 'id';

    // Specify which attributes can be mass-assigned
    protected $fillable = ['mails'];
}
