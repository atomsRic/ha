<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    use HasFactory;

    protected $table = 'borrows'; // ← change to 'transactions' if that is your actual table name in the DB

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date'    => 'date',
        'return_date' => 'date',
    ];

    /**
     * The student who borrowed the book.
     * Fixes: "Undefined method 'user'" — BorrowController lines 20, 67, 86, 129, 164
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The book that was borrowed.
     * Fixes: "Undefined method 'book'" errors
     */
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}