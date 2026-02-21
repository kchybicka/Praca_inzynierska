<?php

namespace App\Entity;

use App\Repository\UzytkownikRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity]
class Uzytkownik implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $imie = null;

    #[ORM\Column(length: 100)]
    private ?string $nazwisko = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private ?string $haslo = null;

    #[ORM\Column(length: 50)]
    private ?string $rola = 'strazak';

    #[ORM\OneToOne(
        mappedBy: 'uzytkownik',
        targetEntity: Strazak::class,
        cascade: ['persist', 'remove'],
        fetch: 'EXTRA_LAZY'
    )]
    private ?Strazak $strazak = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getImie(): ?string
    {
        return $this->imie;
    }

    public function setImie(string $imie): self
    {
        $this->imie = $imie;
        return $this;
    }

    public function getNazwisko(): ?string
    {
        return $this->nazwisko;
    }

    public function setNazwisko(string $nazwisko): self
    {
        $this->nazwisko = $nazwisko;
        return $this;
    }

    public function getPelneImie(): string
    {
        return trim(($this->imie ?? '') . ' ' . ($this->nazwisko ?? ''));
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getPassword(): string
    {
        return $this->haslo;
    }

    public function setHaslo(string $haslo): self
    {
        $this->haslo = $haslo;
        return $this;
    }

    public function eraseCredentials(): void
    {
    }

    public function getRoles(): array
    {
        $roles = ['ROLE_USER'];
        if ($this->rola === 'administrator') {
            $roles[] = 'ROLE_ADMIN';
        }
        return $roles;
    }

    public function getRola(): ?string
    {
        return $this->rola;
    }

    public function setRola(string $rola): self
    {
        $this->rola = $rola;
        return $this;
    }

    public function getStrazak(): ?Strazak
    {
        return $this->strazak;
    }

    // Setter uproszczony — bez wzajemnego wywoływania setUzytkownik()
    public function setStrazak(?Strazak $strazak): self
    {
        $this->strazak = $strazak;
        return $this;
    }
}
