<?php

namespace App\Entity;

use App\Repository\ZdarzenieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Zdarzenie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $typ_zdarzenia = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $data = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 7)]
    private ?string $szerokosc_geograficzna = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 7)]
    private ?string $dlugosc_geograficzna = null;

    #[ORM\Column(length: 50)]
    private ?string $status = 'nowe';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adres = null;

    #[ORM\OneToMany(mappedBy: 'zdarzenie', targetEntity: CzasTrwania::class, cascade: ['persist', 'remove'])]
    private Collection $czasyTrwania;

    public function __construct()
    {
        $this->czasyTrwania = new ArrayCollection();
        $this->data = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypZdarzenia(): ?string
    {
        return $this->typ_zdarzenia;
    }

    public function setTypZdarzenia(string $typ): self
    {
        $this->typ_zdarzenia = $typ;
        return $this;
    }

    public function getData(): ?\DateTimeInterface
    {
        return $this->data;
    }

    public function setData(\DateTimeInterface $data): self
    {
        $this->data = $data;
        return $this;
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

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getAdres(): ?string
    {
        return $this->adres;
    }

    public function setAdres(?string $adres): self
    {
        $this->adres = $adres;
        return $this;
    }

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $opis = null;

    public function getOpis(): ?string
    {
        return $this->opis;
    }

    public function setOpis(?string $opis): static
    {
        $this->opis = $opis;
        return $this;
    }

    /**
     * @return Collection<int,CzasTrwania>
     */
    public function getCzasyTrwania(): Collection
    {
        return $this->czasyTrwania;
    }
}
