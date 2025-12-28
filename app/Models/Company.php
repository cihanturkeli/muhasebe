<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'tax_number',
        'phone',
        'address',
        'logo',
        'domain',
        'enabled',
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'company_user')
                    ->withTimestamps();
    }

    public function currencies()
    {
        return $this->hasMany(Currency::class);
    }

    public function taxes()
    {
        return $this->hasMany(Tax::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function customerGroups()
    {
        return $this->hasMany(CustomerGroup::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}
