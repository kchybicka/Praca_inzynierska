<?php

namespace App\Entity;

use App\Repository\StrazakRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Strazak
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(
        inversedBy: 'strazak',
        targetEntity: Uzytkownik::class,
        fetch: 'EXTRA_LAZY'
    )]
    #[ORM\JoinColumn(name: 'ID_uzytkownika', nullable: false)]
    private ?Uzytkownik $uzytkownik = null;

    #[ORM\Column]
    private ?bool $dostepnosc = false;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $ostatniaAktualizacjaDostepnosci = null;

    #[ORM\OneToMany(mappedBy: 'strazak', targetEntity: RozmieszczenieStrazakow::class)]
    private Collection $rozmieszczenia;

    public function __construct()
    {
        $this->rozmieszczenia = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUzytkownik(): ?Uzytkownik
    {
        return $this->uzytkownik;
    }

    // Setter uproszczony — bez wzajemnego wywoływania setStrazak()
    public function setUzytkownik(?Uzytkownik $uzytkownik): self
    {
        $this->uzytkownik = $uzytkownik;
        return $this;
    }

    public function isDostepnosc(): ?bool
    {
        return $this->dostepnosc;
    }

    public function setDostepnosc(bool $dostepnosc): self
    {
        $this->dostepnosc = $dostepnosc;
        $this->ostatniaAktualizacjaDostepnosci = new \DateTime();
        return $this;
    }

    public function getOstatniaAktualizacjaDostepnosci(): ?\DateTimeInterface
    {
        return $this->ostatniaAktualizacjaDostepnosci;
    }

    /**
     * @return Collection<int,RozmieszczenieStrazakow>
     */
    public function getRozmieszczenia(): Collection
    {
        return $this->rozmieszczenia;
    }
}
