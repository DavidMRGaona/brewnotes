<?php

namespace App\DataFixtures;

use App\Entity\Recipe;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class RecipeFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $recipes = [
            [
                'name' => 'V60 Pour Over',
                'description' => 'Método clásico de goteo con filtro V60. Resalta la acidez y notas florales del café.',
                'coffeeAmount' => 20.0,
                'waterAmount' => 300.0,
                'waterTemperature' => 92,
                'grindSize' => 'medium-fine',
                'brewTime' => 240,
                'roastLevel' => 'medium'
            ],
            [
                'name' => 'French Press',
                'description' => 'Método de inmersión completa que produce un café con cuerpo y sabor intenso.',
                'coffeeAmount' => 30.0,
                'waterAmount' => 450.0,
                'waterTemperature' => 95,
                'grindSize' => 'coarse',
                'brewTime' => 240,
                'roastLevel' => 'medium-dark'
            ],
            [
                'name' => 'Chemex',
                'description' => 'Filtro grueso que produce un café limpio y brillante con gran claridad de sabores.',
                'coffeeAmount' => 25.0,
                'waterAmount' => 400.0,
                'waterTemperature' => 93,
                'grindSize' => 'medium-coarse',
                'brewTime' => 300,
                'roastLevel' => 'light-medium'
            ],
            [
                'name' => 'AeroPress',
                'description' => 'Método versátil que combina inmersión y presión para un café suave y concentrado.',
                'coffeeAmount' => 17.0,
                'waterAmount' => 250.0,
                'waterTemperature' => 85,
                'grindSize' => 'fine',
                'brewTime' => 90,
                'roastLevel' => 'medium'
            ],
            [
                'name' => 'Espresso',
                'description' => 'Extracción bajo presión que produce un café concentrado con crema característica.',
                'coffeeAmount' => 18.0,
                'waterAmount' => 36.0,
                'waterTemperature' => 93,
                'grindSize' => 'very-fine',
                'brewTime' => 25,
                'roastLevel' => 'medium-dark'
            ],
            [
                'name' => 'Cold Brew',
                'description' => 'Extracción en frío durante horas que resulta en un café suave y menos ácido.',
                'coffeeAmount' => 100.0,
                'waterAmount' => 1000.0,
                'waterTemperature' => 20,
                'grindSize' => 'coarse',
                'brewTime' => 43200, // 12 horas en segundos
                'roastLevel' => 'medium'
            ],
            [
                'name' => 'Moka Pot',
                'description' => 'Método italiano que usa vapor para crear un café fuerte similar al espresso.',
                'coffeeAmount' => 20.0,
                'waterAmount' => 200.0,
                'waterTemperature' => 100,
                'grindSize' => 'fine',
                'brewTime' => 300,
                'roastLevel' => 'dark'
            ],
            [
                'name' => 'Kalita Wave',
                'description' => 'Dripper japonés con fondo plano que proporciona extracción uniforme.',
                'coffeeAmount' => 22.0,
                'waterAmount' => 350.0,
                'waterTemperature' => 91,
                'grindSize' => 'medium-fine',
                'brewTime' => 270,
                'roastLevel' => 'light'
            ]
        ];

        foreach ($recipes as $recipeData) {
            $recipe = new Recipe();
            $recipe->setName($recipeData['name'])
                ->setDescription($recipeData['description'])
                ->setCoffeeAmount($recipeData['coffeeAmount'])
                ->setWaterAmount($recipeData['waterAmount'])
                ->setWaterTemperature($recipeData['waterTemperature'])
                ->setGrindSize($recipeData['grindSize'])
                ->setBrewTime($recipeData['brewTime'])
                ->setRoastLevel($recipeData['roastLevel']);

            $manager->persist($recipe);
        }

        $manager->flush();
    }
}