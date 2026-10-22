# Requisitos documentales del módulo 3

El formulario consulta los documentos del trámite seleccionado al motor SWI-Prolog mediante `POST /consulta` (`consultar_documentos`). Para desarrollo, abre una terminal en la raíz del proyecto y ejecuta:

```sh
swipl prolog/kb/servidor.pl
```

El servicio escucha en `http://127.0.0.1:8081`. Laravel usa ese valor por defecto; se puede cambiar con `PROLOG_API_URL` y, si se configura autenticación en Prolog, con `PROLOG_API_KEY` en `.env`.

En otra terminal, ejecuta las migraciones para crear las tablas de agendas y la observación del Director:

```sh
php artisan migrate
```

La validación de cada archivo (tipo y máximo de 10 MB) se mantiene en Laravel. El formulario también evita continuar mientras haya requisitos obligatorios que Prolog devuelva sin archivo asociado.
