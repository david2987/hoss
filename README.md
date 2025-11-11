# HOSS - Agente de Inversiones

Sitio web estático desarrollado con PHP, HTML, CSS y Bootstrap 5 para HOSS Agente de Inversiones.

## Estructura del Proyecto

```
hoss/
├── index.php              # Página principal (NOSOTROS)
├── servicios.php          # Página de servicios
├── comisiones.php         # Página de comisiones
├── resumen-cuenta.php     # Página de resumen de cuenta
├── contacto.php           # Página de contacto
├── includes/
│   ├── header.php        # Header reutilizable
│   └── footer.php         # Footer reutilizable
├── assets/
│   ├── css/
│   │   └── style.css     # Estilos personalizados
│   └── js/
│       └── main.js       # JavaScript personalizado
└── README.md
```

## Características

- **Diseño Responsive**: Compatible con dispositivos móviles, tablets y desktop
- **Bootstrap 5**: Framework CSS para un diseño moderno y responsive
- **PHP**: Para incluir componentes reutilizables (header y footer)
- **CSS Personalizado**: Colores y estilos específicos de la marca
- **Sin Base de Datos**: Sitio completamente estático

## Páginas

1. **NOSOTROS** (`index.php`): Información sobre la empresa, misión, visión, propósito y valores
2. **SERVICIOS** (`servicios.php`): Muestra los 4 servicios principales (Dólar, Financiamiento, Inversiones, Otros)
3. **COMISIONES** (`comisiones.php`): Tabla completa de comisiones por tipo de operación
4. **RESUMEN DE CUENTA** (`resumen-cuenta.php`): Página con botón CTA para acceder al resumen
5. **CONTACTO** (`contacto.php`): Información de contacto de la empresa

## Colores Principales

- **Dark Blue**: `#282c34` (Header, Footer, Navegación)
- **Light Grey**: `#f5f5f5` (Fondo de contenido)
- **Teal**: `#61dafb` (Acentos, logo)
- **Blue**: `#4a76e0` (Acentos, gradientes)

## Requisitos

- Servidor web con PHP (XAMPP, WAMP, MAMP, etc.)
- Navegador web moderno

## Instalación

1. Coloca los archivos en la carpeta `htdocs` de XAMPP (o equivalente)
2. Inicia el servidor Apache
3. Accede a `http://localhost/hoss/` en tu navegador

## Navegación

El menú de navegación está presente en todas las páginas y permite navegar entre las diferentes secciones del sitio.

## Notas

- El sitio es completamente estático, no requiere base de datos
- Los iconos de servicios están creados con SVG
- El diseño es responsive y se adapta a diferentes tamaños de pantalla
- Bootstrap Icons se utiliza para los iconos de contacto

