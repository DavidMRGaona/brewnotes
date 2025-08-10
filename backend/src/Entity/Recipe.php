<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\RecipeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RecipeRepository::class)]
#[ApiResource]
class Recipe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $name = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?float $coffeeAmount = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?float $waterAmount = null;

    #[ORM\Column(type: 'integer')]
    #[Assert\NotBlank]
    #[Assert\Range(min: 60, max: 100)]
    private ?int $waterTemperature = null;

    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank]
    private ?string $grindSize = null;

    #[ORM\Column(type: 'integer')]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?int $brewTime = null;

    #[ORM\Column(type: 'string', length: 50)]
    #[Assert\NotBlank]
    private ?string $roastLevel = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $createdAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getCoffeeAmount(): ?float
    {
        return $this->coffeeAmount;
    }

    public function setCoffeeAmount(float $coffeeAmount): static
    {
        $this->coffeeAmount = $coffeeAmount;
        return $this;
    }

    public function getWaterAmount(): ?float
    {
        return $this->waterAmount;
    }

    public function setWaterAmount(float $waterAmount): static
    {
        $this->waterAmount = $waterAmount;
        return $this;
    }

    public function getWaterTemperature(): ?int
    {
        return $this->waterTemperature;
    }

    public function setWaterTemperature(int $waterTemperature): static
    {
        $this->waterTemperature = $waterTemperature;
        return $this;
    }

    public function getGrindSize(): ?string
    {
        return $this->grindSize;
    }

    public function setGrindSize(string $grindSize): static
    {
        $this->grindSize = $grindSize;
        return $this;
    }

    public function getBrewTime(): ?int
    {
        return $this->brewTime;
    }

    public function setBrewTime(int $brewTime): static
    {
        $this->brewTime = $brewTime;
        return $this;
    }

    public function getRoastLevel(): ?string
    {
        return $this->roastLevel;
    }

    public function setRoastLevel(string $roastLevel): static
    {
        $this->roastLevel = $roastLevel;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getRatio(): float
    {
        if ($this->coffeeAmount === null || $this->coffeeAmount === 0.0) {
            return 0.0;
        }
        
        return round($this->waterAmount / $this->coffeeAmount, 1);
    }
}