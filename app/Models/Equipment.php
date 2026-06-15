<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Equipment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'inventory_number',
        'name',
        'category_id',
        'office_id',
        'model',
        'serial_number',
        'manufacturer',
        'purchase_date',
        'price',
        'status',
        'condition',
        'description',
        'specifications',
        'warranty_months',
        'warranty_expiry'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
        'price' => 'decimal:2',
        'specifications' => 'array',
    ];

    // Автоматический расчет даты окончания гарантии
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($equipment) {
            $equipment->calculateWarrantyExpiry();
        });

        static::updating(function ($equipment) {
            $equipment->calculateWarrantyExpiry();
        });
    }

    public function calculateWarrantyExpiry()
    {
        if ($this->warranty_months > 0 && $this->purchase_date) {
            $this->warranty_expiry = Carbon::parse($this->purchase_date)->addMonths($this->warranty_months);
        } else {
            $this->warranty_expiry = null;
        }
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EquipmentCategory::class, 'category_id');
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }
}
