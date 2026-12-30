<?php

namespace App\Command;

use App\Entity\Furgoneta;
use App\Entity\Pasajero;
use App\Entity\Trabajador;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\When;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[When(env: 'dev')]
#[When(env: 'test')]
#[AsCommand(name: 'app:demo', description: 'Carga datos ficticios en una base de transporte vacía.')]
final class DemoCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserPasswordHasherInterface $hasher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        foreach ([Trabajador::class, Pasajero::class, Furgoneta::class] as $clase) {
            if ($this->em->getRepository($clase)->count([]) > 0) {
                $io->warning('La base ya contiene registros. No se ha modificado nada.');

                return Command::FAILURE;
            }
        }

        $vehiculos = [];
        foreach (['Norte 01' => 'Ford Transit', 'Sur 02' => 'Renault Master', 'Reserva 03' => 'Fiat Ducato'] as $nombre => $marca) {
            $vehiculo = (new Furgoneta())
                ->setNombreFurgoneta($nombre)
                ->setMarca($marca)
                ->setMatricula('DEMO-0'.(count($vehiculos) + 1));
            $vehiculos[] = $vehiculo;
            $this->em->persist($vehiculo);
        }

        foreach ([
            ['encargado', 'Encargado', 'Marta', 'Ríos', null],
            ['chofer', 'Chofer', 'Álex', 'Luna', $vehiculos[0]],
            ['chofer_sur', 'Chofer', 'Inés', 'Soto', $vehiculos[1]],
        ] as $i => [$usuario, $rol, $nombre, $apellido, $vehiculo]) {
            $persona = (new Trabajador())
                ->setUsuario($usuario)
                ->setRol($rol)
                ->setNombreTrabajador($nombre)
                ->setApellidosTrabajador($apellido)
                ->setTelefonoTrabajador(sprintf('000 100 %03d', $i + 1))
                ->setFurgoneta($vehiculo);
            $persona->setPassword($this->hasher->hashPassword($persona, 'transporte-demo'));
            $this->em->persist($persona);
        }

        $movilidad = ['Autónomo', 'Bastón', 'Andador', 'Silla de Ruedas'];
        $nombres = [
            'Vega Sol', 'Bruno Vidal', 'Lía Serra', 'Hugo Mora', 'Clara Alba', 'Leo Prado',
            'Ada Vega', 'Óscar Mar', 'Iris Costa', 'Nora Cano', 'Pablo Río', 'Diana Gil',
        ];
        foreach ($nombres as $i => $nombreCompleto) {
            [$nombre, $apellido] = explode(' ', $nombreCompleto);
            $ida = intdiv($i, 6);
            $vuelta = $i % 6 === 0 ? 1 - $ida : $ida;
            $ruta = $i % 6 < 3 ? 'Centro' : 'Parque';
            $pasajero = (new Pasajero())
                ->setNombrePasajero($nombre)
                ->setApellidosPasajero($apellido)
                ->setTelefonoPasajero(sprintf('000 200 %03d', $i + 1))
                ->setDireccionPasajero('Calle del Ejemplo, '.($i + 1))
                ->setMovilidadPasajero($movilidad[$i % 4])
                ->setFurgonetaM($vehiculos[$ida])
                ->setRutaM($ruta)
                ->setHorarioM(new \DateTime(sprintf('08:%02d', 10 * ($i % 6))))
                ->setFurgonetaT($vehiculos[$vuelta])
                ->setRutaT($ruta)
                ->setHorarioT(new \DateTime(sprintf('17:%02d', 50 - 10 * ($i % 6))));
            $this->em->persist($pasajero);
        }

        $this->em->flush();
        $io->success('Demo creada con 3 trabajadores, 3 vehículos y 12 pasajeros ficticios.');

        return Command::SUCCESS;
    }
}
