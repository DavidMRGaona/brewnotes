<?php

namespace App\Tests\Entity;

use App\Entity\Recipe;
use PHPUnit\Framework\TestCase;

class RecipeTest extends TestCase
{
    public function testCanCreateRecipe(): void
    {
        $recipe = new Recipe();
        
        $this->assertInstanceOf(Recipe::class, $recipe);
    }
    
    public function testCanSetAndGetName(): void
    {
        $recipe = new Recipe();
        $name = 'V60 Pour Over';
        
        $recipe->setName($name);
        
        $this->assertEquals($name, $recipe->getName());
    }
    
    public function testCanSetAndGetDescription(): void
    {
        $recipe = new Recipe();
        $description = 'Classic pour over method with V60 dripper';
        
        $recipe->setDescription($description);
        
        $this->assertEquals($description, $recipe->getDescription());
    }
    
    public function testCanSetAndGetCoffeeAmount(): void
    {
        $recipe = new Recipe();
        $coffeeAmount = 20.0;
        
        $recipe->setCoffeeAmount($coffeeAmount);
        
        $this->assertEquals($coffeeAmount, $recipe->getCoffeeAmount());
    }
    
    public function testCanSetAndGetWaterAmount(): void
    {
        $recipe = new Recipe();
        $waterAmount = 300.0;
        
        $recipe->setWaterAmount($waterAmount);
        
        $this->assertEquals($waterAmount, $recipe->getWaterAmount());
    }
    
    public function testCanSetAndGetWaterTemperature(): void
    {
        $recipe = new Recipe();
        $temperature = 92;
        
        $recipe->setWaterTemperature($temperature);
        
        $this->assertEquals($temperature, $recipe->getWaterTemperature());
    }
    
    public function testCanSetAndGetGrindSize(): void
    {
        $recipe = new Recipe();
        $grindSize = 'medium-fine';
        
        $recipe->setGrindSize($grindSize);
        
        $this->assertEquals($grindSize, $recipe->getGrindSize());
    }
    
    public function testCanSetAndGetBrewTime(): void
    {
        $recipe = new Recipe();
        $brewTime = 240; // seconds
        
        $recipe->setBrewTime($brewTime);
        
        $this->assertEquals($brewTime, $recipe->getBrewTime());
    }
    
    public function testCanSetAndGetRoastLevel(): void
    {
        $recipe = new Recipe();
        $roastLevel = 'medium';
        
        $recipe->setRoastLevel($roastLevel);
        
        $this->assertEquals($roastLevel, $recipe->getRoastLevel());
    }
    
    public function testCanCalculateRatio(): void
    {
        $recipe = new Recipe();
        $recipe->setCoffeeAmount(20.0);
        $recipe->setWaterAmount(300.0);
        
        $expectedRatio = 15.0; // 300/20 = 15:1
        
        $this->assertEquals($expectedRatio, $recipe->getRatio());
    }
}