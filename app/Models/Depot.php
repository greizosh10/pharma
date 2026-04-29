<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;
use App\Models\User;
use App\Models\Category;


class Depot extends Model
{

    protected $fillable = [
        'scientific_name', 'trade_name', 'category_id',
        'manufacturer', 'quantity',
        'expir_date', 'price','user_id'
    ];
    use HasFactory;


    public function carts()
    {
        return $this->belongsToMany(Cart::class)->withPivot('quntity');
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favoraits', 'depot_id', 'user_id');
    }
    
    public function Category()
    {
        return $this->belongsToMany(Category::class);
    }
    
    public function Users()
    {
        return $this->belongsToMany(User::class);
    }
}
