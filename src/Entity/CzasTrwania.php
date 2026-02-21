<?php

namespace App\Entity;

use App\Repository\CzasTrwaniaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: \App\Repository\CzasTrwaniaRepository::class)]
class CzasTrwania
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Zdarzenie::class, inversedBy: 'czasyTrwania')]
    #[ORM\JoinColumn(name: 'ID_zdarzenia', nullable: false)]
    private ?Zdarzenie $zdarzenie = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $poczatek_zdarzenia = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $koniec_zdarzenia = null;

    #[ORM\OneToMany(mappedBy: 'czasTrwania', targetEntity: RozmieszczenieStrazakow::class, cascade: ['persist', 'remove'])]
    private Collection $rozmieszczenia;

    public function __construct()
    {
        $this->rozmieszczenia = new ArrayCollection();
        $this->poczatek_zdarzenia = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getZdarzenie(): ?Zdarzenie
    {
        return $this->zdarzenie;
    }

    public function setZdarzenie(Zdarzenie $zdarzenie): self
    {
        $this->zdarzenie = $zdarzenie;
        return $this;
    }

    public function getPoczatekZdarzenia(): ?\DateTimeInterface
    {
        return $this->poczatek_zdarzenia;
    }

    public function setPoczatekZdarzenia(\DateTimeInterface $dt): self
    {
        $this->poczatek_zdarzenia = $dt;
        return $this;
    }

    public function getKoniecZdarzenia(): ?\DateTimeInterface
    {
        return $this->koniec_zdarzenia;
    }

    public function setKoniecZdarzenia(?\DateTimeInterface $dt): self
    {
        $this->koniec_zdarzenia = $dt;
        return $this;
    }

    /**
     * @return Collection<int,RozmieszczenieStrazakow>
     */
    public function getRozmieszczenia(): Collection
    {
        return $this->rozmieszczenia;
    }
}
