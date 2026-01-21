<?php

namespace App\Entity;

use App\Repository\ProduktRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProduktRepository::class)]
class Produkt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nazev = null;

    #[ORM\Column]
    private ?float $cena = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $popis = null;

    #[ORM\Column]
    private ?bool $skladem = null;

    #[ORM\Column]
    private array $kategorie = [];

    /**
     * Gets the product ID.
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Gets the product name.
     * @return string|null
     */
    public function getNazev(): ?string
    {
        return $this->nazev;
    }

    /**
     * Sets the product name.
     * @param string $nazev
     * @return static
     */
    public function setNazev(string $nazev): static
    {
        $this->nazev = $nazev;
        return $this;
    }

    /**
     * Gets the product price.
     * @return float|null
     */
    public function getCena(): ?float
    {
        return $this->cena;
    }

    /**
     * Sets the product price.
     * @param float $cena
     * @return static
     */
    public function setCena(float $cena): static
    {
        $this->cena = $cena;
        return $this;
    }

    /**
     * Gets the product description.
     * @return string|null
     */
    public function getPopis(): ?string
    {
        return $this->popis;
    }

    /**
     * Sets the product description.
     * @param string|null $popis
     * @return static
     */
    public function setPopis(?string $popis): static
    {
        $this->popis = $popis;
        return $this;
    }

    /**
     * Checks if the product is in stock.
     * @return bool|null
     */
    public function isSkladem(): ?bool
    {
        return $this->skladem;
    }

    /**
     * Sets the product stock availability.
     * @param bool $skladem
     * @return static
     */
    public function setSkladem(bool $skladem): static
    {
        $this->skladem = $skladem;
        return $this;
    }

    /**
     * Gets the product categories.
     * @return array
     */
    public function getKategorie(): array
    {
        return $this->kategorie;
    }

    /**
     * Sets the product categories.
     * @param array $kategorie
     * @return static
     */
    public function setKategorie(array $kategorie): static
    {
        $this->kategorie = $kategorie;
        return $this;
    }
}
