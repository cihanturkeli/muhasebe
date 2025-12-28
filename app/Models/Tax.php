<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tax extends Model
{
    use SoftDeletes;

    protected $fillable = ['company_id', 'name', 'rate', 'type', 'enabled'];
    protected $casts = ['rate' => 'decimal:4', 'enabled' => 'boolean'];

    public function company() { return $this->belongsTo(Company::class); }
}
