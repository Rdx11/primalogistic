<?php

namespace App\Models;

use App\Enums\DocumentType;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'type',
        'document_number',
        'file_path',
        'notes',
        'issued_at',
        'created_by',
    ];

    protected $appends = [
        'file_exists',
    ];

    protected function casts(): array
    {
        return [
            'type' => DocumentType::class,
            'issued_at' => 'date',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected function fileExists(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->file_path !== null && Storage::exists($this->file_path),
        );
    }
}
