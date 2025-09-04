<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    // use HasFactory;

    use SoftDeletes, HasUuids;


protected $fillable = [
    'users_id',
    'first_name',
    'last_name',
    'address',
    'city',
    'country',
    'zip_code',
    'phone',
    'notes',
    'payment_method',
    'total_price',
    'status',
    'transaction_status',
];

    protected $hidden = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id', 'id');
    }

    public function transactionDetail()
    {
        return $this->hasMany(TransactionDetail::class, 'transactions_id');
    }

}
