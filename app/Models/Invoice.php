<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'contact_id',
        'currency_id',
        'category_id',
        'invoice_number',
        'invoiced_at',
        'due_at',
        'status',
        'recurring_type',
        'recurring_interval',
        'recurring_period',
        'recurring_count',
        'recurring_next_date',
        'amount',
        'tax_amount',
        'discount_amount',
        'total',
        'notes',
        'footer',
        'attachment',
        'enabled',
    ];

    protected $casts = [
        'invoiced_at' => 'date',
        'due_at' => 'date',
        'recurring_next_date' => 'date',
        'recurring_interval' => 'integer',
        'recurring_count' => 'integer',
        'amount' => 'decimal:4',
        'tax_amount' => 'decimal:4',
        'discount_amount' => 'decimal:4',
        'total' => 'decimal:4',
        'enabled' => 'boolean',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', 'paid')
                     ->where('due_at', '<', now());
    }

    // Helper methods
    public function isOverdue()
    {
        return $this->status !== 'paid' && $this->due_at < now();
    }

    public function getStatusBadgeClass()
    {
        return match($this->status) {
            'draft' => 'bg-secondary',
            'sent' => 'bg-info',
            'viewed' => 'bg-primary',
            'partial' => 'bg-warning',
            'paid' => 'bg-success',
            'cancelled' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function getStatusLabel()
    {
        return match($this->status) {
            'draft' => 'Taslak',
            'sent' => 'Gönderildi',
            'viewed' => 'Görüntülendi',
            'partial' => 'Kısmi Ödendi',
            'paid' => 'Ödendi',
            'cancelled' => 'İptal',
            default => ucfirst($this->status),
        };
    }
}
