<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    use HasFactory;
    protected $table = 'service_types';

    // Specify the custom primary key
    protected $primaryKey = 'service_type_id';

    // Define the fillable fields
    protected $fillable = [
        'service_type_name',
        'is_active',
    ];

    // Auto-incrementing primary key
    public $incrementing = true;
    public $timestamps = false;
    // Specify the primary key type
    protected $keyType = 'int';

    // Relationship with User (optional, if 'created_by' exists)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
