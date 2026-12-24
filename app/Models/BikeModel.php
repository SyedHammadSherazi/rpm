<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasUrduContent;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BikeModel extends Model
{
    use HasFactory, HasUrduContent;

    protected $fillable = ['make', 'name', 'engine_cc', 'description', 'description_ur'];

    protected function casts(): array
    {
        return [
            'engine_cc' => 'integer',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'bike_model_product');
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->make.' '.$this->name);
    }
}
