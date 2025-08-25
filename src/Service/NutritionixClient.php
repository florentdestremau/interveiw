<?php

namespace App\Service;

use App\Entity\Ingredient;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class NutritionixClient
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        #[Autowire(env: 'NUTRITIONIX_APP_KEY')]
        private readonly string $nutritionixApiKey,
        #[Autowire(env: 'NUTRITIONIX_APP_ID')]
        private readonly string $nutritionixAppId,
    ) {
    }

    public function getNutrientData(Ingredient $ingredient): array
    {
        $response = $this->httpClient->request('POST', 'https://trackapi.nutritionix.com/v2/natural/nutrients', [
            'headers' => [
                'x-app-id' => $this->nutritionixAppId,
                'x-app-key' => $this->nutritionixApiKey,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'query' => $ingredient->getQuantity().' '.$ingredient->getName(),
            ],
        ]);

        return $response->toArray();
    }

    public function getCalories(Ingredient $ingredient): float
    {
        $data = $this->getNutrientData($ingredient);

        return $data['foods'][0]['nf_calories'] ?? 0.0;
    }
}
