<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipments extends Model
{
    use HasFactory;

    protected $table = 'shipement';

    protected $fillable = [
        'sender_name',
        'receiver_name',
        'pickup_address',
        'delivery_address',
        'weight',
        'shipment_type',
        'price'
    ];
}
