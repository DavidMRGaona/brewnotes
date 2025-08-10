<?php

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Recipe;
use Doctrine\ORM\EntityManagerInterface;

class RecipeApiTest extends ApiTestCase
{
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
    }

    public function testGetRecipesCollection(): void
    {
        $response = static::createClient()->request('GET', '/api/recipes');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertJsonContains([
            '@context' => '/api/contexts/Recipe',
            '@id' => '/api/recipes',
            '@type' => 'Collection',
        ]);
        $this->assertGreaterThanOrEqual(8, count($response->toArray()['member']));
    }

    public function testCreateRecipe(): void
    {
        $response = static::createClient()->request('POST', '/api/recipes', [
            'headers' => ['Content-Type' => 'application/ld+json'],
            'json' => [
                'name' => 'Test Recipe API',
                'description' => 'Test recipe created via API',
                'coffeeAmount' => 25.0,
                'waterAmount' => 375.0,
                'waterTemperature' => 90,
                'grindSize' => 'medium',
                'brewTime' => 180,
                'roastLevel' => 'light'
            ]
        ]);

        $this->assertResponseStatusCodeSame(201);
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertJsonContains([
            '@context' => '/api/contexts/Recipe',
            '@type' => 'Recipe',
            'name' => 'Test Recipe API',
            'description' => 'Test recipe created via API',
            'coffeeAmount' => 25,
            'waterAmount' => 375,
            'waterTemperature' => 90,
            'grindSize' => 'medium',
            'brewTime' => 180,
            'roastLevel' => 'light'
        ]);
    }

    public function testGetRecipe(): void
    {
        $recipe = new Recipe();
        $recipe->setName('Get Test Recipe')
            ->setDescription('Recipe for GET test')
            ->setCoffeeAmount(20.0)
            ->setWaterAmount(300.0)
            ->setWaterTemperature(92)
            ->setGrindSize('medium-fine')
            ->setBrewTime(240)
            ->setRoastLevel('medium');

        $this->entityManager->persist($recipe);
        $this->entityManager->flush();

        $response = static::createClient()->request('GET', '/api/recipes/' . $recipe->getId());

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Recipe',
            '@type' => 'Recipe',
            'name' => 'Get Test Recipe',
            'description' => 'Recipe for GET test'
        ]);
    }

    public function testUpdateRecipe(): void
    {
        $recipe = new Recipe();
        $recipe->setName('Update Test Recipe')
            ->setDescription('Recipe for UPDATE test')
            ->setCoffeeAmount(20.0)
            ->setWaterAmount(300.0)
            ->setWaterTemperature(92)
            ->setGrindSize('medium-fine')
            ->setBrewTime(240)
            ->setRoastLevel('medium');

        $this->entityManager->persist($recipe);
        $this->entityManager->flush();

        static::createClient()->request('PATCH', '/api/recipes/' . $recipe->getId(), [
            'headers' => ['Content-Type' => 'application/merge-patch+json'],
            'json' => [
                'name' => 'Updated Recipe Name',
                'description' => 'Updated description',
                'coffeeAmount' => 22,
                'waterAmount' => 330.0,
                'waterTemperature' => 88,
                'grindSize' => 'coarse',
                'brewTime' => 300,
                'roastLevel' => 'dark'
            ]
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@type' => 'Recipe',
            'name' => 'Updated Recipe Name',
            'description' => 'Updated description',
            'coffeeAmount' => 22
        ]);
    }

    public function testDeleteRecipe(): void
    {
        $recipe = new Recipe();
        $recipe->setName('Delete Test Recipe')
            ->setDescription('Recipe for DELETE test')
            ->setCoffeeAmount(20.0)
            ->setWaterAmount(300.0)
            ->setWaterTemperature(92)
            ->setGrindSize('medium-fine')
            ->setBrewTime(240)
            ->setRoastLevel('medium');

        $this->entityManager->persist($recipe);
        $this->entityManager->flush();
        $id = $recipe->getId();

        static::createClient()->request('DELETE', '/api/recipes/' . $id);

        $this->assertResponseStatusCodeSame(204);

        // Verify the recipe was deleted
        $deletedRecipe = $this->entityManager->getRepository(Recipe::class)->find($id);
        $this->assertNull($deletedRecipe);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->entityManager->close();
    }
}