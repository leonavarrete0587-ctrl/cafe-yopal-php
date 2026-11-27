# Café Yopal — Sitio web en PHP

Proyecto académico para la evidencia **GA7-220501096-AA4-EV03** del programa Análisis y Desarrollo de Software (SENA).

## Descripción
Sitio web adaptable para una cafetería ficticia de Yopal, Casanare. Incluye navegación, presentación del negocio, catálogo de productos generado desde PHP y formulario de contacto con validación del lado del servidor.

## Tecnologías
- PHP 8 o superior
- HTML5 semántico
- CSS3 y diseño responsive
- Git para control de versiones

## Ejecutar localmente
1. Instalar PHP 8 o XAMPP.
2. Abrir una terminal en la carpeta del proyecto.
3. Ejecutar: `php -S localhost:8000`
4. Abrir `http://localhost:8000` en el navegador.

Con XAMPP, copiar la carpeta `cafe_yopal_php` a `htdocs` e ingresar a `http://localhost/cafe_yopal_php/`.

## Estructura
- `index.php`: estructura HTML, datos del menú y validación del formulario.
- `assets/css/estilos.css`: estilos y adaptación a móviles.
- `README.md`: documentación.

## Control de versiones
```bash
git init
git add .
git commit -m "Primer desarrollo del sitio Café Yopal en PHP"
git branch -M main
git remote add origin https://github.com/USUARIO/cafe-yopal-php.git
git push -u origin main
```
Reemplaza `USUARIO` por tu usuario de GitHub y crea previamente un repositorio público llamado `cafe-yopal-php`.
