<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BussinessCategory extends Model
{
    use HasFactory;

    protected $table = 'business_categories';

    // Specify the custom primary key
    protected $primaryKey = 'business_category_id';

    // Define the fillable fields
    protected $fillable = [
        'category_name',
        'is_active',
    ];

    // Auto-incrementing primary key
    public $incrementing = true;
    public $timestamps = false;
    // Specify the primary key type
    protected $keyType = 'int';

    // Relationship with User (optional)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
