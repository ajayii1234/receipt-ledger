<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vendor',
        'date',
        'currency',
        'total_amount',
        'tax_amount',
        'notes',
        'category',
        'uploaded_file_path',
    ];

    protected $casts = [
        'date' => 'date',
        'total_amount' => 'decimal:6',
        'tax_amount' => 'decimal:6',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(ReceiptItem::class);
    }

    protected static function booted()
    {
        static::deleting(function (Receipt $receipt) {
            // delete related items within DB transaction if possible
            $receipt->items()->delete();
        });
    }
}
