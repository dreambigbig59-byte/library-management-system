<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowTransaction extends Model
{
    protected $fillable = [
        'book_id',
        'member_id',
        'issued_by',
        'issue_date',
        'due_date',
        'return_date',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION: BOOK
    |--------------------------------------------------------------------------
    */

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION: MEMBER
    |--------------------------------------------------------------------------
    */

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION: ISSUED BY USER
    |--------------------------------------------------------------------------
    */

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /*
    |--------------------------------------------------------------------------
    | OVERDUE CHECK
    |--------------------------------------------------------------------------
    */

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'issued'
            && now()->toDateString() > $this->due_date?->toDateString();
    }
}