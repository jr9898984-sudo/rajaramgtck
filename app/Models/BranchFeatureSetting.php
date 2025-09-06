<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchFeatureSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_entity_id','feature_option_id','enabled','config'
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'config' => 'array'
    ];

    public function option()
    {
        return $this->belongsTo(BranchFeatureOption::class,'feature_option_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class,'branch_entity_id');
    }
}
