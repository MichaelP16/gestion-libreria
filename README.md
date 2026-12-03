# BookManager

## Sistema de Gestión de Librería

BookManager es una aplicación web creada para centralizar el registro y la administración de una librería. Permite gestionar tiendas y títulos, visualizar información general en un tablero principal y consultar editoriales asociadas a cada publicación.

El proyecto fue desarrollado como una aplicación CRUD con PHP y MySQL. Su objetivo es ofrecer una solución clara, funcional y fácil de mantener, aplicando programación orientada a objetos, separación de responsabilidades y buenas prácticas de seguridad para operaciones sobre la base de datos.

## Descripción del desarrollo

El desarrollo comenzó con el análisis de una base de datos existente basada en el ejemplo de librería. A partir de ese modelo se seleccionaron los procesos principales del sistema:

1. Consultar y administrar tiendas.
2. Registrar y actualizar títulos publicados.
3. Relacionar cada título con su editorial.
4. Presentar indicadores generales en un dashboard.
5. Confirmar las operaciones mediante validaciones y mensajes claros.

Después se construyó una interfaz web adaptable con Bootstrap 5. Las vistas compartidas forman los formularios, las acciones de crear, editar y eliminar se separan en archivos específicos y los datos se gestionan desde clases del modelo.

El proyecto también incorpora mensajería temporal para mostrar el resultado de las operaciones, protección frente a solicitudes CSRF y escapes de salida para reducir el riesgo de ejecución de contenido no confiable en el navegador.

## Funcionalidades

- Dashboard con:
  - Cantidad de tiendas registradas.
  - Cantidad de títulos registrados.
  - Cantidad de editoriales.
  - Precio promedio de los títulos.
  - Lista de publicaciones recientes.
- Gestión completa de tiendas:
  - Crear, listar, editar y eliminar.
  - Validación de campos obligatorios y formatos permitidos.
- Gestión completa de títulos:
  - Crear, listar, editar y eliminar.
  - Asociación con una editorial existente.
  - Registro de precio, avance, ventas, fecha de publicación, contrato y notas.
- Navegación lateral adaptable para escritorio y dispositivos móviles.
- Confirmación antes de eliminar registros.

## Estrategia de desarrollo

La estrategia técnica se basa en cuatro principios:

- **Arquitectura modular:** la conexión, los modelos, las vistas y los recursos compartidos están separados en carpetas con responsabilidades distintas.
- **Programación orientada a objetos:** las entidades `Tienda`, `Titulo` y `Publicador` concentran propiedades, validaciones y acceso a los datos.
- **Acceso seguro a datos:** todas las consultas dinámicas usan PDO y sentencias preparadas con parámetros con nombre.
- **Validación en varias capas:** el navegador verifica campos requeridos, los modelos comprueban tipos y límites, y la base de datos conserva restricciones adicionales.

### Flujo de desarrollo

1. Preparación del entorno PHP y MySQL.
2. Importación del esquema y los datos de ejemplo.
3. Implementación de la conexión PDO.
4. Creación de modelos y operaciones CRUD.
5. Construcción de formularios y vistas compartidas.
6. Integración del dashboard y los indicadores.
7. Aplicación de validaciones, CSRF y escape de salida.
8. Pruebas manuales de creación, edición y eliminación.
9. Configuración y despliegue local o en un servicio de hosting.

## Tecnologías utilizadas

- PHP 8 con tipos estrictos y programación orientada a objetos.
- MySQL/MariaDB.
- PDO para la conexión y las consultas preparadas.
- HTML5 y CSS3.
- Bootstrap 5.
- Bootstrap Icons.
- JavaScript de Bootstrap.

## Arquitectura del proyecto

```text
bookmanager/
├── index.php                 # Dashboard principal
├── config/
│   └── database.php          # Conexión PDO y credenciales
├── database/
│   └── dblibreria.sql        # Esquema y datos de ejemplo
├── models/
│   ├── Publicador.php        # Consulta de editoriales
│   ├── Tienda.php            # Modelo y CRUD de tiendas
│   └── Titulo.php            # Modelo y CRUD de títulos
├── views/
│   ├── tiendas/
│   │   ├── index.php         # Listado
│   │   ├── crear.php         # Alta
│   │   ├── editar.php        # Modificación
│   │   ├── eliminar.php      # Confirmación y baja
│   │   └── _form.php         # Formulario compartido
│   └── titulos/
│       ├── index.php
│       ├── crear.php
│       ├── editar.php
│       ├── eliminar.php
│       └── _form.php
├── includes/
│   ├── header.php            # Diseño compartido y navegación
│   ├── footer.php
│   └── helpers.php           # URL base, escape HTML, flash y CSRF
└── assets/
    ├── css/
    ├── js/
    └── fonts/
```

## Modelo de datos

El archivo `database/dblibreria.sql` contiene el esquema completo de la librería. Las tablas utilizadas directamente por la interfaz actual son:

- `tiendas`: datos de ubicación y términos de pago de cada tienda.
- `titulos`: información editorial, comercial y contractual de las publicaciones.
- `publicadores`: editoriales disponibles para asociar a un título.

Además, el respaldo incluye otras tablas del modelo original, como `autores`, `ventas`, `detalle_venta`, `derechos`, `descuento`, `fotografias`, `biografias` y `titulo_autor`.

## Requisitos

- PHP 8.0 o superior.
- Extensión PDO MySQL habilitada.
- MySQL o MariaDB.
- Servidor web Apache, como XAMPP, Laragon o WAMP.
- Navegador web moderno.

## Ejecución local

### 1. Instalar el proyecto

Coloca la carpeta `bookmanager` dentro del directorio público del servidor local, por ejemplo:

- XAMPP: `htdocs/bookmanager`
- Laragon: `www/bookmanager`

### 2. Crear la base de datos

1. Abre phpMyAdmin.
2. Crea una base de datos llamada `dblibreria`.
3. Selecciona la nueva base.
4. Usa **Importar** y carga `database/dblibreria.sql`.

### 3. Configurar la conexión

Revisa `config/database.php`. La configuración local predeterminada es:

```php
private string $host   = 'localhost';
private string $dbname = 'dblibreria';
private string $user   = 'root';
private string $pass   = '';
```

Modifica estos valores únicamente si tu instalación utiliza otras credenciales.

### 4. Abrir la aplicación

En el navegador visita:

```text
http://localhost/bookmanager/
```

## Despliegue en hosting

Los pasos generales para publicar la aplicación en un hosting con PHP y MySQL son:

1. Crear la base de datos desde el panel del proveedor.
2. Importar `database/dblibreria.sql` mediante phpMyAdmin.
3. Reemplazar las credenciales locales de `config/database.php` por las credenciales remotas.
4. Subir el contenido de `bookmanager` al directorio público del dominio, normalmente `htdocs`.
5. Abrir la URL del sitio y comprobar el dashboard.
6. Crear una tienda y un título de prueba para verificar que las operaciones CRUD funcionan.

Las credenciales reales no deben mostrarse ni compartirse en archivos públicos. Se recomienda mantenerlas fuera del control de versiones o utilizar variables de entorno cuando el hosting las permita.

## Seguridad implementada

- Consultas PDO con sentencias preparadas.
- Validaciones para evitar datos vacíos, duplicados o valores fuera de rango.
- Identificadores de registro utilizados como parámetros, no concatenados en las consultas.
- Tokens CSRF en los formularios y comprobación antes de procesar solicitudes POST.
- Escape HTML mediante `htmlspecialchars` al mostrar datos dinámicos.
- Eliminaciones realizadas mediante formularios POST.
- Mensajes internos registrados con `error_log` en lugar de exponer detalles de conexión.

## Pruebas realizadas

Antes de considerar terminada una versión deben comprobarse los siguientes escenarios:

- Acceso al dashboard sin registros y con datos cargados.
- Creación de una tienda con datos válidos.
- Rechazo de una tienda duplicada o con campos inválidos.
- Modificación de una tienda existente.
- Eliminación confirmada de una tienda.
- Creación de un título asociado a una editorial válida.
- Rechazo de ID duplicado, editorial inexistente o fecha inválida.
- Modificación y eliminación de títulos.
- Funcionamiento de la navegación en pantalla de escritorio y móvil.
- Conexión correcta con credenciales locales y remotas.

