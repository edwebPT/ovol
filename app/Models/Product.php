<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Product extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
    ];

    public function priceLists()
    {
        return $this->belongsToMany(PriceList::class)
            ->withPivot('price');
    }

    public function priceFor($user): float
    {
        $priceListId = $user->price_list_id;

        $override = $this->priceLists()
            ->wherePivot('price_list_id', $priceListId)
            ->first();

        return $override?->pivot?->price ?? $this->price;
    }
}
