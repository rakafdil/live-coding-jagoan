<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Extension extends Model
{
    use HasFactory;

    protected $table = 'extensions';

    protected $fillable = [
        'extnesion',
        'gimmick_price',
        'group',
        'register',
        'categories',
        'terms_and_conditions',
    ];

    public function getCategories()
    {
        return [
            "Popular",
            "Novelty",
            "Other",
            "Technology",
            "Shopping",
            "Food and Drink",
            "Business",
            "Services",
            "Arts and Entertainment",
            "Education",
            "Leisure and Recreation",
            "Geographic",
            "Real Estate",
            "Sports"
        ];
    }
}