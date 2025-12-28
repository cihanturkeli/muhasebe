<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Currency extends Model
{
    use SoftDeletes;

    protected $fillable = ['company_id', 'name', 'code', 'rate', 'precision', 'symbol', 'symbol_first', 'decimal_mark', 'thousands_separator', 'enabled'];
    protected $casts = ['rate' => 'decimal:8', 'symbol_first' => 'boolean', 'enabled' => 'boolean'];

    public function company() { return $this->belongsTo(Company::class); }
}
