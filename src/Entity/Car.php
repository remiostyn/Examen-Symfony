<?php

namespace App\Entity;

use App\Repository\CarRepository;
use Cocur\Slugify\Slugify;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CarRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Car
{
    public const FUELS = ['Essence', 'Diesel', 'Hybride', 'Électrique', 'LPG', 'CNG'];
    public const TRANSMISSIONS = ['Manuelle', 'Automatique'];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: "Veuillez indiquer la marque")]
    #[Assert\Length(max: 100, maxMessage: "La marque ne doit pas dépasser {{ limit }} caractères")]
    private ?string $brand = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: "Veuillez indiquer le modèle")]
    #[Assert\Length(max: 100, maxMessage: "Le modèle ne doit pas dépasser {{ limit }} caractères")]
    private ?string $model = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(length: 255)]
    private ?string $coverImage = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez indiquer le kilométrage")]
    #[Assert\Range(min: 0, max: 2000000, notInRangeMessage: "Le kilométrage doit être compris entre {{ min }} et {{ max }}")]
    private ?int $km = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez indiquer le prix")]
    #[Assert\Range(min: 1, max: 10000000, notInRangeMessage: "Le prix doit être compris entre {{ min }} et {{ max }} €")]
    private ?int $price = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez indiquer le nombre de propriétaires")]
    #[Assert\Range(min: 0, max: 50, notInRangeMessage: "Le nombre de propriétaires doit être compris entre {{ min }} et {{ max }}")]
    private ?int $owners = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez indiquer la cylindrée")]
    #[Assert\Range(min: 0, max: 20000, notInRangeMessage: "La cylindrée doit être comprise entre {{ min }} et {{ max }} cm³")]
    private ?int $displacement = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez indiquer la puissance")]
    #[Assert\Range(min: 1, max: 3000, notInRangeMessage: "La puissance doit être comprise entre {{ min }} et {{ max }} ch")]
    private ?int $power = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Veuillez choisir un carburant")]
    #[Assert\Choice(choices: self::FUELS, message: "Ce carburant n'est pas valide")]
    private ?string $fuel = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez indiquer l'année de mise en circulation")]
    #[Assert\GreaterThanOrEqual(value: 1886, message: "L'année doit être supérieure ou égale à {{ compared_value }}")]
    #[Assert\Expression("value === null or value <= this.getCurrentYear()", message: "L'année ne peut pas être dans le futur")]
    private ?int $year = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Veuillez choisir une transmission")]
    #[Assert\Choice(choices: self::TRANSMISSIONS, message: "Cette transmission n'est pas valide")]
    private ?string $transmission = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "Veuillez écrire une description")]
    #[Assert\Length(min: 20, max: 10000, minMessage: "La description doit faire au moins {{ limit }} caractères", maxMessage: "La description ne doit pas dépasser {{ limit }} caractères")]
    private ?string $description = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 10000, maxMessage: "Les options ne doivent pas dépasser {{ limit }} caractères")]
    private ?string $options = null;

    /**
     * @var Collection<int, Image>
     */
    #[ORM\OneToMany(targetEntity: Image::class, mappedBy: 'car', cascade: ['persist'], orphanRemoval: true)]
    private Collection $images;

    public function __construct()
    {
        $this->images = new ArrayCollection();
    }

    #[ORM\PrePersist]
    public function initializeSlug(): void
    {
        if (empty($this->slug)) {
            $slugify = new Slugify();
            $this->slug = $slugify->slugify($this->getFullName())."-".uniqid();
        }
    }

    public function getFullName(): string
    {
        return $this->brand." ".$this->model;
    }

    public function getCurrentYear(): int
    {
        return (int) date('Y');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(?string $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function getCoverImage(): ?string
    {
        return $this->coverImage;
    }

    public function setCoverImage(?string $coverImage): static
    {
        $this->coverImage = $coverImage;

        return $this;
    }

    public function getKm(): ?int
    {
        return $this->km;
    }

    public function setKm(?int $km): static
    {
        $this->km = $km;

        return $this;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setPrice(?int $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getOwners(): ?int
    {
        return $this->owners;
    }

    public function setOwners(?int $owners): static
    {
        $this->owners = $owners;

        return $this;
    }

    public function getDisplacement(): ?int
    {
        return $this->displacement;
    }

    public function setDisplacement(?int $displacement): static
    {
        $this->displacement = $displacement;

        return $this;
    }

    public function getPower(): ?int
    {
        return $this->power;
    }

    public function setPower(?int $power): static
    {
        $this->power = $power;

        return $this;
    }

    public function getFuel(): ?string
    {
        return $this->fuel;
    }

    public function setFuel(?string $fuel): static
    {
        $this->fuel = $fuel;

        return $this;
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function setYear(?int $year): static
    {
        $this->year = $year;

        return $this;
    }

    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    public function setTransmission(?string $transmission): static
    {
        $this->transmission = $transmission;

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

    public function getOptions(): ?string
    {
        return $this->options;
    }

    public function setOptions(?string $options): static
    {
        $this->options = $options;

        return $this;
    }

    /**
     * @return Collection<int, Image>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(Image $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setCar($this);
        }

        return $this;
    }

    public function removeImage(Image $image): static
    {
        if ($this->images->removeElement($image)) {
            if ($image->getCar() === $this) {
                $image->setCar(null);
            }
        }

        return $this;
    }
}
