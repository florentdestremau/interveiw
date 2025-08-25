<?php

namespace App\Service;

use App\Entity\Ingredient;
use App\Entity\Recipe;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class CaloriesCalculator
{
    public function __construct(
        private readonly NutritionixClient $nutritionixClient,
        private readonly CacheInterface $cache,
    ) {
    }

    public function getRecipeCalories(Recipe $recipe): float
    {
        $calories = 0;

        foreach ($recipe->getIngredients() as $ingredient) {
            $calories += $this->getIngredientCalories($ingredient);
        }

        return $calories;
    }

    private function getIngredientCalories(Ingredient $ingredient): float
    {
        $cacheKey = 'ingredient_calories_'.md5($ingredient->getQuantity().'_'.$ingredient->getName());

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($ingredient) {
            $item->expiresAfter(86400); // 24 hours in seconds

            return $this->nutritionixClient->getCalories($ingredient);
        });
    }
}
