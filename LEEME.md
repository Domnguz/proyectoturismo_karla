# 🇵🇪 PerúMágico — Página de Turismo

## Descripción

Proyecto web estático dinámico en PHP diseñado para mostrar destinos turísticos, recibir mensajes de contacto y gestionar contenido mediante una base de datos MySQL.

## Estructura del proyecto

```text
turismo/
│
├── index.php                  ← Página principal (solo includes)
├── config.php                 ← Conexión a MySQL
├── base_de_datos.sql          ← Script SQL para crear tablas
│
├── includes/                  ← Secciones de la página
│   ├── header.php             ← <head> + navegación
│   ├── hero.php               ← Hero + estadísticas
│   ├── destinos.php           ← Cards de destinos (desde BD)
│   ├── nosotros.php           ← ¿Por qué elegirnos?
│   ├── testimonios.php        ← Opiniones de clientes
│   ├── contacto.php           ← Formulario + lógica PHP
│   └── footer.php             ← Pie de página + <script>
│
├── css/                       ← Estilos separados por sección
│   ├── base.css               ← Variables, reset, botones globales
│   ├── nav.css                ← Barra de navegación
│   ├── hero.css               ← Hero y estadísticas
│   ├── destinos.css           ← Cards de destinos
│   ├── nosotros.css           ← Sección nosotros
│   ├── testimonios.css        ← Sección testimonios
│   ├── contacto.css           ← Formulario de contacto
│   └── footer.css             ← Pie de página
│
└── js/
    └── main.js                ← Menú móvil, scroll, animaciones
```

## Requisitos

- XAMPP instalado
- Servidor Apache y MySQL activos
- Navegador web

## Instalación en XAMPP

1. Copia la carpeta `turismo` a:

```text
C:\xampp\htdocs\turismo\
```

2. Abre `http://localhost/phpmyadmin`
3. Crea una base de datos llamada `turismo_db`
4. En la pestaña **Importar**, selecciona `base_de_datos.sql`
5. Haz clic en **Importar**

## Uso

- Abre `http://localhost/turismo/index.php` para ver la página.
- Los destinos se cargan desde la tabla `destinos`.
- Los mensajes enviados por el formulario se guardan en la tabla `contactos`.

## Agregar destinos

1. En phpMyAdmin, selecciona la base de datos `turismo_db`
2. Abre la tabla `destinos`
3. Haz clic en **Insertar**
4. Completa los campos y guarda el registro

## Mensajes de contacto

- En phpMyAdmin, selecciona `turismo_db`
- Abre la tabla `contactos`
## Área de administrador

- Abre `http://localhost/turismo/admin.php`
- Usuario: `admin`
- Contraseña: `turismo123`
- El panel muestra el total de destinos, mensajes recibidos y los últimos registros.
## Notas

- `index.php` carga todas las secciones mediante `includes/`
- `config.php` contiene la configuración de conexión MySQL
- `main.js` controla el menú móvil, el scroll y las animaciones
