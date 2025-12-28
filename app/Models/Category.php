<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = ['company_id', 'name', 'type', 'color', 'parent_id', 'enabled'];
    protected $casts = ['enabled' => 'boolean'];

    public function company() { return $this->belongsTo(Company::class); }
    public function parent() { return $this->belongsTo(Category::class, 'parent_id'); }
    public function children() { return $this->hasMany(Category::class, 'parent_id'); }
}
