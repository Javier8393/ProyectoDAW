<?php

namespace App\Entity;

use App\Repository\TrabajadorRepository;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity(repositoryClass: TrabajadorRepository::class)]
#[UniqueEntity(fields: ['usuario'], message: 'El usuario ya existe.')]
class Trabajador implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255, unique: true)]
    private ?string $usuario = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $rol = 'Chofer';

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $nombre_trabajador = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $apellidos_trabajador = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $telefono_trabajador = null;

    #[ORM\OneToOne(inversedBy: 'trabajador')]
    private ?Furgoneta $furgoneta = null;

    public function getRoles(): array
    {
        if ($this->getRol() === 'Encargado') {
            return ['ROLE_ENCARGADO'];
        } else {
            return ['ROLE_CHOFER'];
        }
    }

    public function getSalt(): ?string
    {
        return null;
    }

    public function getUsername(): string
    {
        // Devuelve el identificador único (p. ej., nombre de usuario o email)
        return $this->usuario;
    }

    public function eraseCredentials()
    {
        return null;
    }

    public function getUserIdentifier(): string
    {
        return $this->getUsername();
    }

    public function setUserIdentifier(string $username): void
    {
        $this->usuario = $username;
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsuario(): ?string
    {
        return $this->usuario;
    }

    public function setUsuario(string $usuario): static
    {
        $this->usuario = $usuario;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }


    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getRol(): ?string
    {
        return $this->rol;
    }

    public function setRol(string $rol): static
    {
        $this->rol = $rol;

        return $this;
    }

    public function getNombreTrabajador(): ?string
    {
        return $this->nombre_trabajador;
    }

    public function setNombreTrabajador(string $nombre_trabajador): static
    {
        $this->nombre_trabajador = $nombre_trabajador;

        return $this;
    }

    public function getApellidosTrabajador(): ?string
    {
        return $this->apellidos_trabajador;
    }

    public function setApellidosTrabajador(string $apellidos_trabajador): static
    {
        $this->apellidos_trabajador = $apellidos_trabajador;

        return $this;
    }

    public function getNombreApellidos(): string {
        return $this->getNombreTrabajador() . ' ' . $this->getApellidosTrabajador();
    }

    public function getTelefonoTrabajador(): ?string
    {
        return $this->telefono_trabajador;
    }

    public function setTelefonoTrabajador(string $telefono_trabajador): static
    {
        $this->telefono_trabajador = $telefono_trabajador;

        return $this;
    }

    public function getFurgoneta(): ?Furgoneta
    {
        return $this->furgoneta;
    }

    public function setFurgoneta(?Furgoneta $furgoneta): static
    {
        if ($this->furgoneta !== $furgoneta) {
            $this->furgoneta?->setTrabajador(null);
            $this->furgoneta = $furgoneta;
            $furgoneta?->setTrabajador($this);
        }

        return $this;
    }
}
