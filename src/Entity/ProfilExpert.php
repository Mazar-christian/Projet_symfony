<?php

namespace App\Entity;

use App\Repository\ProfilExpertRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProfilExpertRepository::class)]
class ProfilExpert
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $expertise = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $biographie = null;

    #[ORM\Column]
    private ?bool $disponibilite = null;

    #[ORM\ManyToOne(inversedBy: 'profil')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $profil = null;

    /**
     * @var Collection<int, Evenement>
     */
    #[ORM\OneToMany(targetEntity: Evenement::class, mappedBy: 'expert')]
    private Collection $expert;

    public function __construct()
    {
        $this->expert = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getExpertise(): ?string
    {
        return $this->expertise;
    }

    public function setExpertise(string $expertise): static
    {
        $this->expertise = $expertise;

        return $this;
    }

    public function getBiographie(): ?string
    {
        return $this->biographie;
    }

    public function setBiographie(string $biographie): static
    {
        $this->biographie = $biographie;

        return $this;
    }

    public function isDisponibilite(): ?bool
    {
        return $this->disponibilite;
    }

    public function setDisponibilite(bool $disponibilite): static
    {
        $this->disponibilite = $disponibilite;

        return $this;
    }

    public function getProfil(): ?Utilisateur
    {
        return $this->profil;
    }

    public function setProfil(?Utilisateur $profil): static
    {
        $this->profil = $profil;

        return $this;
    }

    /**
     * @return Collection<int, Evenement>
     */
    public function getExpert(): Collection
    {
        return $this->expert;
    }

    public function addExpert(Evenement $expert): static
    {
        if (!$this->expert->contains($expert)) {
            $this->expert->add($expert);
            $expert->setExpert($this);
        }

        return $this;
    }

    public function removeExpert(Evenement $expert): static
    {
        if ($this->expert->removeElement($expert)) {
            // set the owning side to null (unless already changed)
            if ($expert->getExpert() === $this) {
                $expert->setExpert(null);
            }
        }

        return $this;
    }
}
