<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchFeatureOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug','label','category','description','is_active'
    ];

    public function settings()
    {
        return $this->hasMany(BranchFeatureSetting::class,'feature_option_id');
    }
}
