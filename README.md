# Módulo 3 · Revisión de calificaciones

El módulo permite seguir una solicitud de revisión desde la bandeja del asistente hasta la decisión del director. Forma parte del proyecto integrador de gestión académica.

[Portafolio de Briana Chang](https://brichang625.github.io/) · [Historial](https://github.com/brichang625/modulo3_pryct/commits)

## Capturas / Demo

Capturas del módulo de Revisión y Consejo en el sistema integrado de la UEES, con solicitudes de prueba.

![Bandeja de solicitudes del asistente](docs/screenshots/main.png)

![Bandeja del director](docs/screenshots/director.png)

![Agendas del Consejo](docs/screenshots/agendas.png)

![Resoluciones](docs/screenshots/resoluciones.png)

Prueba el recorrido con datos de demostración en una base local.

1. Abre [la bandeja del asistente](http://127.0.0.1:8000/revision/asistente). Filtra por **Revisión de Calificación** y estado **Enviado**.
2. Abre una solicitud y revisa su detalle. Si la remites al director, comprueba que figure como **Pendiente Director**.
3. En [la bandeja del director](http://127.0.0.1:8000/revision/director), localiza el mismo caso y registra una decisión.
4. Vuelve a la bandeja del asistente y busca el caso por su estado final, **Aprobado** o **Rechazado**.

## Funcionalidad

- [x] Filtrar solicitudes por trámite y estado. [Commit](https://github.com/brichang625/modulo3_pryct/commit/8ab2ac04c255953a1f491a70e50faf4f47656563)
- [x] Consultar un caso y guardar la revisión del asistente. [Commit](https://github.com/brichang625/modulo3_pryct/commit/8ab2ac04c255953a1f491a70e50faf4f47656563)
- [x] Registrar la decisión del director y sus observaciones. [Commit](https://github.com/brichang625/modulo3_pryct/commit/8ab2ac04c255953a1f491a70e50faf4f47656563)
- [x] Consultar las agendas y resoluciones del consejo. [Commit](https://github.com/brichang625/modulo3_pryct/commit/8ab2ac04c255953a1f491a70e50faf4f47656563)

## Tecnologías

PHP 8.2 o superior de la serie 8 · Laravel 12 · Fortify · Blade · PostgreSQL · PHPWord · Vite

## Ejecución

Necesitas Git, Composer, Node.js con npm y PHP con el controlador PDO de PostgreSQL y las extensiones XML y ZIP. Usa una base de datos local nueva para esta prueba.

```bash
git clone https://github.com/brichang625/modulo3_pryct.git
cd modulo3_pryct
composer install
cp .env.example .env
php artisan key:generate
createdb modulo3_local
```

El comando `createdb` requiere un servidor PostgreSQL activo y permisos para crear bases. También puedes crear `modulo3_local` desde pgAdmin. En `.env`, configura `DB_CONNECTION=pgsql`, `DB_DATABASE=modulo3_local` y ajusta `DB_HOST`, `DB_PORT`, `DB_USERNAME` y `DB_PASSWORD` a tu servidor local. No publiques el archivo `.env`.

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Abre [la aplicación local](http://127.0.0.1:8000) y sigue la demo. Ejecuta la carga inicial de datos una sola vez para evitar duplicados. Para consultar las rutas disponibles, ejecuta `php artisan route:list` desde otra terminal.

## Métricas de Progreso

| Indicador | Valor |
|---|---|
| Commits al actualizar este README | 2 |
| Issues / PRs fusionados | 0 / 0 |
| Cobertura de pruebas | Sin medir |
| Última actualización | 2026-12-16 |

## Reflexión y Aprendizajes

La bandeja de entrada filtra por estado. Por eso, una solicitud que se remite al director puede desaparecer de la vista inicial aunque siga guardada. Buscar el mismo identificador con el nuevo filtro permite distinguir un cambio de estado de una pérdida de datos.\n\nEl controlador comprueba que el caso esté pendiente antes de aceptar la decisión. Una prueba útil sería enviar dos decisiones para el mismo caso y verificar que la segunda no sobrescriba la primera.
