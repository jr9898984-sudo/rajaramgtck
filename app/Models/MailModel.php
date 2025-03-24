<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailModel extends Model
{
    use HasFactory;

    protected $table = 'mail_details';  // Table Name
    protected $primaryKey = 'mail_id';  // Primary Key
    public $timestamps = true;  // Enable timestamps (created_at, updated_at)

    protected $fillable = [
        'company_id',
        'entity_id',
        'branch_id',
        'state_id',
        'is_active',
        'subject',
        'sending_mail',
        'from_address',
        'body',
    ];

    // Define Relationships
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
}
