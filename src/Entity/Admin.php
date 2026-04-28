<?php
namespace App\Entity;

use App\Repository\AdminRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: AdminRepository::class)]
class Admin implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $pseudo = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $motdepasse = null;

    public function getId(): ?int { return $this->id; }

    public function getPseudo(): ?string { return $this->pseudo; }
    public function setPseudo(string $pseudo): static { $this->pseudo = $pseudo; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getMotdepasse(): ?string { return $this->motdepasse; }
    public function setMotdepasse(string $motdepasse): static { $this->motdepasse = $motdepasse; return $this; }

    // ✅ Méthodes requises par UserInterface
    public function getUserIdentifier(): string { return $this->email; }

    public function getRoles(): array { return ['ROLE_ADMIN']; }

    public function getPassword(): string { return $this->motdepasse; }

    public function eraseCredentials(): void {}
    public function getSalt(): ?string 
{ 
    return null; 
}

public function getUsername(): string 
{ 
    return $this->email; 
}
}