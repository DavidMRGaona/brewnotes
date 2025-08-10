<?php

namespace App\Tests\Repository;

use App\Entity\Recipe;
use App\Repository\RecipeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class RecipeRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;
    private RecipeRepository $repository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        
        $this->repository = $this->entityManager->getRepository(Recipe::class);
    }

    public function testCanSaveRecipe(): void
    {
        $recipe = new Recipe();
        $recipe->setName('Test Recipe')
            ->setDescription('Test Description')
            ->setCoffeeAmount(20.0)
            ->setWaterAmount(300.0)
            ->setWaterTemperature(92)
            ->setGrindSize('medium-fine')
            ->setBrewTime(240)
            ->setRoastLevel('medium');

        $this->repository->save($recipe, true);

        $this->assertNotNull($recipe->getId());
        $this->assertEquals('Test Recipe', $recipe->getName());
    }

    public function testCanFindRecipeById(): void
    {
        $recipe = new Recipe();
        $recipe->setName('Find Test Recipe')
            ->setDescription('Find Test Description')
            ->setCoffeeAmount(18.0)
            ->setWaterAmount(270.0)
            ->setWaterTemperature(90)
            ->setGrindSize('medium')
            ->setBrewTime(180)
            ->setRoastLevel('light');

        $this->repository->save($recipe, true);
        $id = $recipe->getId();

        $foundRecipe = $this->repository->find($id);

        $this->assertNotNull($foundRecipe);
        $this->assertEquals('Find Test Recipe', $foundRecipe->getName());
        $this->assertEquals(18.0, $foundRecipe->getCoffeeAmount());
    }

    public function testCanFindAllRecipes(): void
    {
        // Clear existing data
        $this->entityManager->createQuery('DELETE FROM App\Entity\Recipe')->execute();

        $recipe1 = new Recipe();
        $recipe1->setName('Recipe 1')
            ->setDescription('Description 1')
            ->setCoffeeAmount(20.0)
            ->setWaterAmount(300.0)
            ->setWaterTemperature(92)
            ->setGrindSize('medium-fine')
            ->setBrewTime(240)
            ->setRoastLevel('medium');

        $recipe2 = new Recipe();
        $recipe2->setName('Recipe 2')
            ->setDescription('Description 2')
            ->setCoffeeAmount(22.0)
            ->setWaterAmount(330.0)
            ->setWaterTemperature(88)
            ->setGrindSize('coarse')
            ->setBrewTime(300)
            ->setRoastLevel('dark');

        $this->repository->save($recipe1, true);
        $this->repository->save($recipe2, true);

        $recipes = $this->repository->findAll();

        $this->assertCount(2, $recipes);
    }

    public function testCanRemoveRecipe(): void
    {
        $recipe = new Recipe();
        $recipe->setName('Recipe to Remove')
            ->setDescription('Will be removed')
            ->setCoffeeAmount(15.0)
            ->setWaterAmount(225.0)
            ->setWaterTemperature(85)
            ->setGrindSize('fine')
            ->setBrewTime(120)
            ->setRoastLevel('light');

        $this->repository->save($recipe, true);
        $id = $recipe->getId();

        $this->repository->remove($recipe, true);

        $removedRecipe = $this->repository->find($id);
        $this->assertNull($removedRecipe);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->entityManager->close();
    }
}