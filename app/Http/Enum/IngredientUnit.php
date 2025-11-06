<?php

namespace App\Http\Enum;

enum IngredientUnit: string 
{
    case GRAMS = 'g';
    case KILOGRAMS = 'kg';
    case SLICE = 'slice';
    case TEASPOON = 'tsp';
    case TABLESPOON = 'tbsp';
    case ML = 'ml';

    public function label(): string
    {
        return match($this) {
            self::GRAMS => 'g',
            self::KILOGRAMS => 'kg',
            self::SLICE => 'tranche',
            self::TEASPOON => 'cueillere a the',
            self::TABLESPOON => 'cueillere a soupe',
            self::ML => 'ml',
        };
    }
}