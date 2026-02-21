<?php

namespace App\Entity;

use App\Repository\HydrantRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HydrantRepository::class)]
class Hydrant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 7)]
    private ?string $szerokosc_geograficzna = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 7)]
    private ?string $dlugosc_geograficzna = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSzerokoscGeograficzna(): ?string
    {
        return $this->szerokosc_geograficzna;
    }

    public function setSzerokoscGeograficzna(string $lat): self
    {
        $this->szerokosc_geograficzna = $lat;
        return $this;
    }

    public function getDlugoscGeograficzna(): ?string
    {
        return $this->dlugosc_geograficzna;
    }

    public function setDlugoscGeograficzna(string $lng): self
    {
        $this->dlugosc_geograficzna = $lng;
        return $this;
    }
}
