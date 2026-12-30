<?php

namespace App\Entity;

use App\Repository\PasajeroRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PasajeroRepository::class)]
class Pasajero
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $nombre_pasajero = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $apellidos_pasajero = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $telefono_pasajero = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $direccion_pasajero = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $movilidad_pasajero = null;

    #[ORM\ManyToOne(inversedBy: 'pasajeros_m')]
    private ?Furgoneta $furgoneta_m = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ruta_m = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $horario_m = null;

    #[ORM\ManyToOne(inversedBy: 'pasajeros_t')]
    private ?Furgoneta $furgoneta_t = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ruta_t = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $horario_t = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombrePasajero(): ?string
    {
        return $this->nombre_pasajero;
    }

    public function setNombrePasajero(string $nombre_pasajero): static
    {
        $this->nombre_pasajero = $nombre_pasajero;

        return $this;
    }

    public function getApellidosPasajero(): ?string
    {
        return $this->apellidos_pasajero;
    }

    public function setApellidosPasajero(string $apellidos_pasajero): static
    {
        $this->apellidos_pasajero = $apellidos_pasajero;

        return $this;
    }

    public function getNombreApellidos(): string {
        return $this->getNombrePasajero() . ' ' . $this->getApellidosPasajero();
    }

    public function getTelefonoPasajero(): ?string
    {
        return $this->telefono_pasajero;
    }

    public function setTelefonoPasajero(string $telefono_pasajero): static
    {
        $this->telefono_pasajero = $telefono_pasajero;

        return $this;
    }

    public function getDireccionPasajero(): ?string
    {
        return $this->direccion_pasajero;
    }

    public function setDireccionPasajero(string $direccion_pasajero): static
    {
        $this->direccion_pasajero = $direccion_pasajero;

        return $this;
    }

    public function getMovilidadPasajero(): ?string
    {
        return $this->movilidad_pasajero;
    }

    public function setMovilidadPasajero(string $movilidad_pasajero): static
    {
        $this->movilidad_pasajero = $movilidad_pasajero;

        return $this;
    }

    public function getFurgonetaM(): ?Furgoneta
    {
        return $this->furgoneta_m;
    }

    public function setFurgonetaM(?Furgoneta $furgoneta_m): static
    {
        $this->furgoneta_m = $furgoneta_m;

        return $this;
    }

    public function getRutaM(): ?string
    {
        return $this->ruta_m;
    }

    public function setRutaM(?string $ruta_m): static
    {
        $this->ruta_m = $ruta_m;

        return $this;
    }

    public function getHorarioM(): ?\DateTimeInterface
    {
        return $this->horario_m;
    }

    public function setHorarioM(?\DateTimeInterface $horario_m): static
    {
        $this->horario_m = $horario_m;

        return $this;
    }

    public function getFurgonetaT(): ?Furgoneta
    {
        return $this->furgoneta_t;
    }

    public function setFurgonetaT(?Furgoneta $furgoneta_t): static
    {
        $this->furgoneta_t = $furgoneta_t;

        return $this;
    }

    public function getRutaT(): ?string
    {
        return $this->ruta_t;
    }

    public function setRutaT(?string $ruta_t): static
    {
        $this->ruta_t = $ruta_t;

        return $this;
    }

    public function getHorarioT(): ?\DateTimeInterface
    {
        return $this->horario_t;
    }

    public function setHorarioT(?\DateTimeInterface $horario_t): static
    {
        $this->horario_t = $horario_t;

        return $this;
    }
}
