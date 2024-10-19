<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BussinessCategory extends Model
{
    use HasFactory;

    // Specify the table name if different from the plural form of the model
    protected $table = 'business_categories';

    // Specify the custom primary key
    protected $primaryKey = 'business_category_id';

    // Auto-incrementing primary key
    public $incrementing = true;

    // Specify the primary key type
    protected $keyType = 'int';

    // Disable timestamps if you don't want `created_at` and `updated_at`
    public $timestamps = false;

    // Define the fillable fields for mass assignment
    protected $fillable = [
        'category_name',
        'is_active',
    ];

    // Relationship with User (optional, if you have it)

}
