# Sistema de Gestión de Transporte

Proyecto final de DAW para organizar el transporte adaptado de un centro de día. Cada pasajero puede tener una furgoneta, una ruta y un horario distintos para la ida y la vuelta. Las rutas se agrupan por turno y las paradas se ordenan por hora.

## Recorrido por la aplicación

- El **encargado** gestiona pasajeros, vehículos y trabajadores. Desde la ficha de edición de un trabajador puede asignarle una furgoneta libre. El listado de trabajadores permite desasignarla. El panel de rutas reúne las de todos los conductores.
- El **chófer** consulta su ficha, la furgoneta asignada, sus pasajeros y sus rutas. Si un pasajero viaja con él en ambos turnos, aparece una sola vez en la lista.
- Las fichas de pasajeros permiten registrar la movilidad, los datos de contacto y ambos turnos. Los listados incluyen buscador. En móvil se accede a la navegación con el botón **Menú**.

## Instalación local

Se necesitan PHP 8.2 o compatible con las versiones de `composer.lock`, Composer 2 y SQLite mediante la extensión `pdo_sqlite`. Para ejecutar las pruebas también hacen falta las extensiones habituales de PHPUnit, entre ellas DOM, XML y mbstring. Comprueba los módulos de PHP con `php -m`. La primera instalación necesita acceso a Internet para descargar las dependencias.

En una copia nueva del repositorio, desde la raíz donde está `composer.json`, ejecuta los comandos en este orden.

```sh
php bin/setup-local.php
composer install
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:demo
php bin/console asset-map:compile
php -S 127.0.0.1:8000 -t public
```

Abre [la aplicación local](http://127.0.0.1:8000). Detén el servidor con Ctrl+C. Para volver a arrancarlo basta con repetir el último comando. Vuelve a ejecutar `asset-map:compile` si cambias los archivos de `assets/` y utilizas este servidor de PHP.

El primer comando genera un secreto aleatorio en `.env.local`. Si el archivo ya existe, lo respeta. En ese caso comprueba que contiene un valor propio para `APP_SECRET` y que la conexión apunta a una base local de desarrollo.

## Demostración

`app:demo` crea tres cuentas, tres vehículos y doce pasajeros ficticios. Solo está disponible en desarrollo y pruebas. Si ya hay trabajadores, pasajeros o vehículos, el comando termina sin cambiar nada.

| Usuario | Contraseña de demostración | Recorrido sugerido |
| --- | --- | --- |
| `encargado` | `transporte-demo` | Abre **Rutas de los choferes** o **Pasajeros**. La cuenta empieza sin vehículo. |
| `chofer` | `transporte-demo` | Consulta los pasajeros de **Norte 01** y abre **Rutas**. |
| `chofer_sur` | `transporte-demo` | Comprueba los turnos de **Sur 02**. |

**Reserva 03** queda libre para probar asignaciones. Estas cuentas son públicas y se han preparado para uso local. Mantén la demostración en `127.0.0.1` y utiliza exclusivamente datos ficticios.

## Datos y migraciones

- SQLite guarda los datos en `var/transporte.db` por defecto. La migración inicial reconstruye el esquema en una base vacía. No importa ni convierte bases históricas.
- Para hacer otra prueba desde cero, usa una copia nueva o configura en `.env.local` una ruta de SQLite nueva, por ejemplo `DATABASE_URL="sqlite:///%kernel.project_dir%/var/otra-demo.db"`. Ejecuta la migración y carga la demo en esa base.
- Mantén fuera de Git las bases, volcados SQL, secretos locales y datos personales. El directorio público del servidor debe ser `public/`.

## Verificación

```sh
composer validate --strict
php bin/console doctrine:schema:validate
php bin/console lint:container
php bin/console lint:twig templates
php bin/phpunit
```

PHPUnit crea una base SQLite en memoria para cada prueba. Comprueba la autenticación, los permisos, las altas, las ediciones, las bajas, las asignaciones de vehículos, el orden de las rutas y la protección frente a una segunda carga de la demo. La validación de Doctrine comprueba por separado la base creada con la migración.

## Estructura

El proyecto utiliza Symfony 6.4, Doctrine ORM, SQLite, Twig, CSS y JavaScript con AssetMapper.

| Ruta | Contenido |
| --- | --- |
| `src/Controller/` y `src/Form/` | Navegación, permisos y formularios |
| `src/Entity/` y `src/Repository/` | Modelo de datos y consultas |
| `src/Command/DemoCommand.php` | Generación de la demostración |
| `templates/`, `assets/` y `public/css/` | Interfaz, interacciones y estilos |
| `migrations/` | Esquema de SQLite |
| `tests/` | Pruebas funcionales |

## Licencia

Uso restringido. Este repositorio no concede una licencia de redistribución.
