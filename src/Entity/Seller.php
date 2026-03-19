<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\BooleanFilter;
use ApiPlatform\Doctrine\Orm\Filter\RangeFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use App\Repository\SellerRepository;
use Carbon\Carbon;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

use function Symfony\Component\String\u;

#[ORM\Entity(repositoryClass: SellerRepository::class)]
#[ApiResource(
    description: "A seller entity to get Informations about the seller",
    normalizationContext: ['groups' => ['seller:read']],
    denormalizationContext: ['groups' => ['seller:write']],
    paginationItemsPerPage: 15,
    formats: [
        'jsonld' => ['application/ld+json'],
        'json' => ['application/json'],
        'html' => ['text/html'],
        'jsonhal' => ['application/json+hal'],
        'csv' => ['text/csv'],
    ],
)]

#[ApiFilter(
   BooleanFilter::class,
)]
class Seller
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['seller:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['seller:read', 'seller:write'])]
    #[ApiFilter(
        SearchFilter::class,
        strategy:'partial',
    )]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    #[Groups(['seller:read', 'seller:write'])]
    #[ApiFilter(
        SearchFilter::class,
        strategy:'partial',
    )]
    private ?string $decription = null;

    #[ORM\Column]
    #[Groups(['seller:read', 'seller:write'])]
    private ?int $age = null;

    #[ORM\Column]
    #[Groups(['seller:read', 'seller:write'])]
    #[ApiFilter(
        RangeFilter::class,
    )]
    private ?int $rating = null;

    #[ORM\Column]
    #[Groups(['seller:read', 'seller:write'])]
    #[ApiFilter(
   BooleanFilter::class,
   properties: ['isAdmin']
)]
    private ?bool $isAdmin = null;


    #[Groups(['seller:read'])]
    private ?\DateTimeImmutable $hiringDate = null;

    public function __construct()
    {
        $this->hiringDate = new \DateTimeImmutable();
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

    public function getDecription(): ?string
    {
        return $this->decription;
    }

    // Truncate the description to 20 characters and add "..." at the end if it's longer than 20 characters
    #[Groups(['seller:read'])]
    public function getShortDecription(): ?string
    {
        return u($this->decription)->truncate(30,'...');
    }


    public function setDecription(string $decription): static
    {
        $this->decription = $decription;

        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(int $age): static
    {
        $this->age = $age;

        return $this;
    }

    public function getRating(): ?int
    {
        return $this->rating;
    }

    public function setRating(int $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    public function getIsAdmin(): ?bool
    {
        return $this->isAdmin;
    }

    public function setIsAdmin(bool $isAdmin): static
    {
        $this->isAdmin = $isAdmin;

        return $this;
    }

    public function getHiringDate(): ?\DateTimeImmutable
    {
        return $this->hiringDate;
    }
    /**
     * A humans readable format of the hiring date, for example "2 years ago"
     */
    #[Groups(['seller:read'])]
    public function getHiringDateAgo(): string
    {
        return Carbon::parse($this->hiringDate)->diffForHumans();
    }
}
