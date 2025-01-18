<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewNotificationSkillsModel extends Model
{
    protected $table = 'new_notification_skilled_wages';

    // Specify the primary key
    protected $primaryKey = 'new_notification_id';
    public $timestamps = false;

    protected $fillable = ['notification_date',
     'highly_skilled',
     'skilled',
     'semi_skilled',
     'unskilled',
     'state_id',
     'is_active'];
}
