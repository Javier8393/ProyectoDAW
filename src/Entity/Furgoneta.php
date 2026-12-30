<?php

namespace App\Entity;

use App\Repository\FurgonetaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: FurgonetaRepository::class)]
class Furgoneta
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $nombre_furgoneta = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $marca = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $matricula = null;

    #[ORM\OneToOne(mappedBy: 'furgoneta', targetEntity: Trabajador::class)]
    private ?Trabajador $trabajador = null;

    #[ORM\OneToMany(mappedBy: 'furgoneta_m', targetEntity: Pasajero::class)]
    private Collection $pasajeros_m;

    #[ORM\OneToMany(mappedBy: 'furgoneta_t', targetEntity: Pasajero::class)]
    private Collection $pasajeros_t;

    public function __construct()
    {
        $this->pasajeros_m = new ArrayCollection();
        $this->pasajeros_t = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombreFurgoneta(): ?string
    {
        return $this->nombre_furgoneta;
    }

    public function setNombreFurgoneta(string $nombre_furgoneta): static
    {
        $this->nombre_furgoneta = $nombre_furgoneta;

        return $this;
    }

    public function getMarca(): ?string
    {
        return $this->marca;
    }

    public function setMarca(string $marca): static
    {
        $this->marca = $marca;

        return $this;
    }

    public function getMatricula(): ?string
    {
        return $this->matricula;
    }

    public function setMatricula(string $matricula): static
    {
        $this->matricula = $matricula;

        return $this;
    }

    public function getTrabajador(): ?Trabajador
    {
        return $this->trabajador;
    }

    public function setTrabajador(?Trabajador $trabajador): static
    {
        $this->trabajador = $trabajador;

        return $this;
    }

    /**
     * @return Collection<int, Pasajero>
     */
    public function getPasajerosM(): Collection
    {
        return $this->pasajeros_m;
    }

    public function addPasajerosM(Pasajero $pasajerosM): static
    {
        if (!$this->pasajeros_m->contains($pasajerosM)) {
            $this->pasajeros_m->add($pasajerosM);
            $pasajerosM->setFurgonetaM($this);
        }

        return $this;
    }

    public function removePasajerosM(Pasajero $pasajerosM): static
    {
        if ($this->pasajeros_m->removeElement($pasajerosM)) {
            // Ponemos la furgoneta del pasajero a null
            if ($pasajerosM->getFurgonetaM() === $this) {
                $pasajerosM->setFurgonetaM(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Pasajero>
     */
    public function getPasajerosT(): Collection
    {
        return $this->pasajeros_t;
    }

    public function addPasajerosT(Pasajero $pasajerosT): static
    {
        if (!$this->pasajeros_t->contains($pasajerosT)) {
            $this->pasajeros_t->add($pasajerosT);
            $pasajerosT->setFurgonetaT($this);
        }

        return $this;
    }

    public function removePasajerosT(Pasajero $pasajerosT): static
    {
        if ($this->pasajeros_t->removeElement($pasajerosT)) {
            // Ponemos la furgoneta del pasajero a null
            if ($pasajerosT->getFurgonetaT() === $this) {
                $pasajerosT->setFurgonetaT(null);
            }
        }

        return $this;
    }

    public function getPasajeros(): Collection
    {
        $pasajeros = new ArrayCollection();
        $pasajerosM = $this->getPasajerosM();
        $pasajerosT = $this->getPasajerosT();

        // Agrega los pasajeros de la mañana a la colección única
        foreach ($pasajerosM as $pasajero) {
            $pasajeros->add($pasajero);
        }

        // Agrega los pasajeros de la tarde a la colección única, evitando duplicados
        foreach ($pasajerosT as $pasajero) {
            if (!$pasajeros->contains($pasajero)) {
                $pasajeros->add($pasajero);
            }
        }

        return $pasajeros;
    }

    public function desasignarPasajeros(): void
    {
        // Procesar pasajeros de la mañana
        foreach ($this->getPasajerosM() as $pasajeroM) {
            // Ponemos la furgoneta del pasajero a null
            if ($pasajeroM->getFurgonetaM() === $this) {
                $pasajeroM->setFurgonetaM(null);
            }
        }

        // Procesar pasajeros de la tarde
        foreach ($this->getPasajerosT() as $pasajeroT) {
            // Ponemos la furgoneta del pasajero a null
            if ($pasajeroT->getFurgonetaT() === $this) {
                $pasajeroT->setFurgonetaT(null);
            }
        }
    }
}
