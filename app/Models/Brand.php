<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasUrduContent;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory, HasUrduContent;

    protected $fillable = ['name', 'description', 'description_ur'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
