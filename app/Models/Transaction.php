<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'code',
        'status',
        'user_id',
        'approve_id',
        'returned_date',
        'due_date',
        'office_id',
        'status_transaction',
        'note',
        'requested_by',
        'created_at',
        'updated_at',
    ];

    public function detail_transactions()
    {
        return $this->hasMany(DetailTransaction::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function office(){
        return $this->belongsTo(Office::class);
    }

    public function approve(){
        return $this->belongsTo(User::class, 'approve_id', 'id');
    }
}
