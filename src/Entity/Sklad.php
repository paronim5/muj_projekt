<?php

namespace App\Entity;

use App\Repository\SkladRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SkladRepository::class)]
class Sklad
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nazev = null;

    #[ORM\Column(length: 255)]
    private ?string $adresa = null;

    #[ORM\Column]
    private ?int $kapacita = null;

    #[ORM\Column]
    private ?bool $aktivni = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $poznamka = null;

    /**
     * Gets the warehouse ID.
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Gets the warehouse name.
     * @return string|null
     */
    public function getNazev(): ?string
    {
        return $this->nazev;
    }

    /**
     * Sets the warehouse name.
     * @param string $nazev
     * @return static
     */
    public function setNazev(string $nazev): static
    {
        $this->nazev = $nazev;
        return $this;
    }

    /**
     * Gets the warehouse address.
     * @return string|null
     */
    public function getAdresa(): ?string
    {
        return $this->adresa;
    }

    /**
     * Sets the warehouse address.
     * @param string $adresa
     * @return static
     */
    public function setAdresa(string $adresa): static
    {
        $this->adresa = $adresa;
        return $this;
    }

    /**
     * Gets the warehouse capacity.
     * @return int|null
     */
    public function getKapacita(): ?int
    {
        return $this->kapacita;
    }

    /**
     * Sets the warehouse capacity.
     * @param int $kapacita
     * @return static
     */
    public function setKapacita(int $kapacita): static
    {
        $this->kapacita = $kapacita;
        return $this;
    }

    /**
     * Checks if the warehouse is active.
     * @return bool|null
     */
    public function isAktivni(): ?bool
    {
        return $this->aktivni;
    }

    /**
     * Sets the warehouse activity status.
     * @param bool $aktivni
     * @return static
     */
    public function setAktivni(bool $aktivni): static
    {
        $this->aktivni = $aktivni;
        return $this;
    }

    /**
     * Gets the warehouse note.
     * @return string|null
     */
    public function getPoznamka(): ?string
    {
        return $this->poznamka;
    }

    /**
     * Sets the warehouse note.
     * @param string|null $poznamka
     * @return static
     */
    public function setPoznamka(?string $poznamka): static
    {
        $this->poznamka = $poznamka;
        return $this;
    }
}
