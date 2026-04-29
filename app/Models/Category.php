<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Depot;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['Category'];

    public function Ddepot(){
        return $this->hasMany(Depot::class);
    }
}
