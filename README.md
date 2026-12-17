# Módulo 3 · Revisión de calificaciones

Materia: Lenguajes de Programación | Periodo: 2026-2 | Estado: En desarrollo

## Equipo de trabajo

[Briana Chang](https://github.com/brichang625) · Grupo 3, Revisión y Consejo. [Integrantes y aportes del sistema integrado](https://github.com/sandbox-lab-david/proyecto-integrador#créditos).

## Capturas / Demo

Capturas del módulo de Revisión y Consejo en el sistema integrado de la UEES, con solicitudes de prueba.

![Bandeja de solicitudes del asistente](docs/screenshots/main.png)

![Bandeja del director](docs/screenshots/director.png)

![Agendas del Consejo](docs/screenshots/agendas.png)

![Resoluciones](docs/screenshots/resoluciones.png)

Las capturas corresponden al sistema integrado. Para la versión de este repositorio, prueba el recorrido con datos de demostración en una base local.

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
|---|---:|
| [Commits totales](https://github.com/brichang625/modulo3_pryct/commits/main/) | 4 |
| [Issues](https://github.com/brichang625/modulo3_pryct/issues?q=is%3Aissue) / [PRs fusionados](https://github.com/brichang625/modulo3_pryct/pulls?q=is%3Apr+is%3Amerged) | 0 / 1 |
| Cobertura de pruebas | Sin medir |
| Última actualización | 2026-12-17 |

Rama `main`. Incluye la integración de esta documentación.

## Reflexión y Aprendizajes

- **Habilidades desarrolladas.** Aprendí a representar un trámite como una secuencia de estados y a separar las acciones del asistente de las del director.

- **Qué funcionó bien.** Al seguir el mismo identificador entre bandejas entendí por qué una solicitud desaparece del filtro inicial después de remitirla.

- **Qué se podría mejorar.** Añadiría una prueba que envíe dos decisiones sobre el mismo expediente y confirme que la segunda no sobrescribe la primera.

- **Conceptos clave aplicados.** Validación, control de flujo, consultas filtradas y separación entre controladores y vistas.
