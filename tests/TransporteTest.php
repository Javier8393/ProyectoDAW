<?php

namespace App\Tests;

use App\Entity\Furgoneta;
use App\Entity\Pasajero;
use App\Entity\Trabajador;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\DomCrawler\Crawler;

final class TransporteTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $em;
    private CommandTester $demo;

    protected function setUp(): void
    {
        $this->client = self::createClient();
        $this->client->disableReboot();
        $this->client->catchExceptions(false);
        $this->em = self::getContainer()->get(EntityManagerInterface::class);
        self::assertTrue($this->em->getConnection()->getParams()['memory'] ?? false);
        (new SchemaTool($this->em))->createSchema($this->em->getMetadataFactory()->getAllMetadata());
        $this->demo = new CommandTester((new Application(self::$kernel))->find('app:demo'));
        self::assertSame(0, $this->demo->execute([]));
        $this->em->clear();
    }

    private function visitar(string $url): Crawler
    {
        $pagina = $this->client->request('GET', $url);
        self::assertResponseIsSuccessful($url);

        return $pagina;
    }

    private function entrar(string $usuario): void
    {
        $this->visitar('/');
        $this->client->submitForm('Iniciar Sesión', ['_username' => $usuario, '_password' => 'transporte-demo']);
        self::assertResponseRedirects();
        $this->client->followRedirect();
        self::assertResponseRedirects();
        $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('.menu', $usuario);
    }

    private function accion(string $pagina, string $url): void
    {
        $form = $this->visitar($pagina)->filter('form[action="'.$url.'"]')->form();
        $this->client->submit($form);
        self::assertResponseRedirects();
    }

    public function testDemoNoSobrescribeDatos(): void
    {
        self::assertSame(1, $this->demo->execute([]));
        self::assertSame(12, $this->em->getRepository(Pasajero::class)->count([]));
        self::assertSame(3, $this->em->getRepository(Trabajador::class)->count([]));
        self::assertSame(3, $this->em->getRepository(Furgoneta::class)->count([]));
    }

    public function testChoferVeSusPasajerosYRutasOrdenadas(): void
    {
        $this->entrar('chofer');
        self::assertSelectorCount(7, '#myTable tbody tr');
        $this->visitar('/trabajador/2');
        $this->visitar('/furgoneta/1');
        $this->visitar('/pasajero/1');
        $this->visitar('/furgoneta/1/rutas');
        self::assertSelectorTextContains('.rutaM table:first-child', '08:00');
        self::assertSelectorTextContains('.rutaT table tr:nth-child(2)', '17:30');
        $this->accion('/trabajador/2', '/logout');
        $this->client->catchExceptions(true);
        $this->client->request('GET', '/trabajador/2');
        self::assertResponseRedirects();
    }

    public function testChoferNoPuedeConsultarOtrosVehiculosNiAdministrar(): void
    {
        $this->entrar('chofer');
        $this->client->catchExceptions(true);
        foreach (['/pasajero/lista', '/trabajador/1', '/furgoneta/2/rutas', '/pasajero/8', '/trabajador/furgonetas/rutas'] as $url) {
            $this->client->request('GET', $url);
            self::assertResponseStatusCodeSame(403);
            self::assertSelectorTextContains('h1', 'Acceso Denegado');
        }
    }

    public function testPanelDeGestion(): void
    {
        $this->entrar('encargado');
        self::assertSelectorTextContains('.no-data', 'SIN PASAJEROS');
        foreach (['/furgoneta/null', '/furgoneta/null/rutas', '/trabajador/furgonetas/rutas', '/pasajero/lista',
            '/trabajador/lista', '/furgoneta/lista', '/furgoneta/1/pasajeros', '/furgoneta/1/rutas',
            '/pasajero/1/edit', '/trabajador/2/edit', '/furgoneta/1/edit'] as $url) {
            $this->visitar($url);
        }
    }

    public function testAccionesRequierenPostYToken(): void
    {
        $this->entrar('encargado');
        $this->client->catchExceptions(true);
        foreach (['/trabajador/2/desasignar', '/trabajador/2/eliminar', '/pasajero/1/eliminar', '/furgoneta/1/eliminar'] as $url) {
            $this->client->request('GET', $url);
            self::assertResponseStatusCodeSame(405);
            $this->client->request('POST', $url);
            self::assertResponseStatusCodeSame(403);
            self::assertSelectorTextContains('h1', 'Acceso Denegado');
        }
        self::assertSame(12, $this->em->getRepository(Pasajero::class)->count([]));
    }

    public function testAltaEdicionYBajaDeTrabajador(): void
    {
        $this->entrar('encargado');
        $this->visitar('/trabajador/new');
        $datos = [
            'trabajador[usuario]' => 'suplente',
            'trabajador[password]' => 'prueba-local',
            'trabajador[nombre_trabajador]' => 'Luz',
            'trabajador[apellidos_trabajador]' => 'Cano',
            'trabajador[telefono_trabajador]' => '000123456',
        ];
        $this->client->submitForm('Guardar', $datos);
        self::assertResponseRedirects('/trabajador/lista');
        $this->visitar('/trabajador/new');
        $this->client->submitForm('Guardar', $datos);
        self::assertSelectorTextContains('form[name="trabajador"]', 'El usuario ya existe');
        $this->visitar('/trabajador/4/edit');
        $this->client->submitForm('Actualizar', ['trabajador[furgoneta]' => '3']);
        self::assertResponseRedirects('/trabajador/lista');
        $this->visitar('/furgoneta/3');
        self::assertSelectorTextContains('table', 'Luz');
        $this->accion('/trabajador/lista', '/logout');
        $this->visitar('/');
        $this->client->submitForm('Iniciar Sesión', ['_username' => 'suplente', '_password' => 'prueba-local']);
        $this->client->followRedirect();
        self::assertResponseRedirects('/furgoneta/3/pasajeros');
        $this->accion('/trabajador/4', '/logout');
        $this->entrar('encargado');
        $this->accion('/trabajador/lista', '/trabajador/4/desasignar');
        $this->visitar('/furgoneta/3');
        self::assertSelectorTextContains('table', 'Sin asignar');
        $this->accion('/trabajador/lista', '/trabajador/4/eliminar');
        self::assertNull($this->em->find(Trabajador::class, 4));
    }

    public function testPasajeroConTurnoOpcionalYBajaDeVehiculo(): void
    {
        $this->entrar('encargado');
        $this->visitar('/furgoneta/new');
        $this->client->submitForm('Guardar', [
            'furgoneta[nombre_furgoneta]' => 'Extra',
            'furgoneta[marca]' => 'Demo',
            'furgoneta[matricula]' => 'DEMO-04',
        ]);
        self::assertResponseRedirects('/furgoneta/lista');
        $this->visitar('/furgoneta/4/edit');
        $this->client->submitForm('Actualizar', ['furgoneta[nombre_furgoneta]' => 'Extra 04']);
        self::assertResponseRedirects('/furgoneta/lista');
        $this->visitar('/pasajero/new');
        $this->client->submitForm('Añadir nuevo pasajero', [
            'pasajero[nombre_pasajero]' => 'Luz',
            'pasajero[apellidos_pasajero]' => 'Nube',
            'pasajero[telefono_pasajero]' => '000000000',
            'pasajero[direccion_pasajero]' => 'Calle de Prueba',
            'pasajero[movilidad_pasajero]' => 'Andador',
            'pasajero[furgoneta_t]' => '4',
            'pasajero[ruta_t]' => 'Estación',
            'pasajero[horario_t]' => '18:15',
        ]);
        self::assertResponseRedirects('/pasajero/lista');
        $this->visitar('/pasajero/13');
        self::assertSelectorTextContains('table', 'Extra 04');
        $this->visitar('/pasajero/13/edit');
        $this->client->submitForm('Actualizar', ['pasajero[furgoneta_m]' => '1']);
        self::assertResponseRedirects('/pasajero/lista');
        $this->accion('/furgoneta/lista', '/furgoneta/4/eliminar');
        $this->visitar('/pasajero/13');
        self::assertSelectorTextContains('table', 'Norte 01');
        self::assertSelectorTextContains('table', 'Sin asignar');
        $this->accion('/pasajero/lista', '/pasajero/13/eliminar');
        self::assertNull($this->em->find(Pasajero::class, 13));
    }
}
