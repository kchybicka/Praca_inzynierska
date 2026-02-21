<?php

namespace App\Entity;

use App\Repository\RozmieszczenieStrazakowRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'rozmieszczeniestrazakow')]
class RozmieszczenieStrazakow
{
    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: CzasTrwania::class, inversedBy: 'rozmieszczenia')]
    #[ORM\JoinColumn(name: 'ID_Czasu_trwania', referencedColumnName: 'id')]
    private ?CzasTrwania $czasTrwania = null;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Strazak::class, inversedBy: 'rozmieszczenia')]
    #[ORM\JoinColumn(name: 'ID_Strazaka', referencedColumnName: 'id')]
    private ?Strazak $strazak = null;

    public function getCzasTrwania(): ?CzasTrwania
    {
        return $this->czasTrwania;
    }

    public function setCzasTrwania(CzasTrwania $czasTrwania): self
    {
        $this->czasTrwania = $czasTrwania;
        return $this;
    }

    public function getStrazak(): ?Strazak
    {
        return $this->strazak;
    }

    public function setStrazak(Strazak $strazak): self
    {
        $this->strazak = $strazak;
        return $this;
    }
}
