<?php
// Página principal del sitio Café Yopal.
// El catálogo se almacena en un arreglo PHP para facilitar su mantenimiento.
$productos = [
    ["nombre" => "Café Tradicional", "descripcion" => "Café colombiano de aroma intenso y sabor equilibrado.", "precio" => 4500, "icono" => "☕"],
    ["nombre" => "Capuchino", "descripcion" => "Espresso con leche cremosa y una capa suave de espuma.", "precio" => 7000, "icono" => "🥛"],
    ["nombre" => "Latte Vainilla", "descripcion" => "Café espresso, leche vaporizada y un toque de vainilla.", "precio" => 8000, "icono" => "🍮"],
    ["nombre" => "Brownie de la Casa", "descripcion" => "Brownie de chocolate ideal para acompañar tu bebida.", "precio" => 6000, "icono" => "🍫"]
];

// Escapa los textos para mostrarlos de forma segura en HTML.
function e($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

$mensaje = "";
$tipoMensaje = "";

// Procesa y valida el formulario cuando el visitante lo envía.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $consulta = trim($_POST["consulta"] ?? "");

    if ($nombre === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL) || $consulta === "") {
        $mensaje = "Por favor completa todos los campos con información válida.";
        $tipoMensaje = "error";
    } else {
        $mensaje = "¡Gracias, " . e($nombre) . "! Recibimos tu mensaje. Pronto nos comunicaremos contigo.";
        $tipoMensaje = "exito";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Café Yopal: café colombiano, bebidas y repostería para compartir.">
    <title>Café Yopal | Un buen café, buenos momentos</title>
    <!-- El archivo estilos.css está en la raíz del repositorio. -->
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="encabezado">
    <a class="marca" href="#inicio"><span class="marca-icono">☕</span> CAFÉ <b>YOPAL</b></a>
    <nav aria-label="Navegación principal">
        <a href="#inicio">Inicio</a>
        <a href="#nosotros">Nosotros</a>
        <a href="#menu">Menú</a>
        <a href="#contacto">Contacto</a>
    </nav>
</header>

<main>
    <section class="hero" id="inicio">
        <div class="hero-contenido">
            <span class="etiqueta">EL SABOR DE NUESTRA TIERRA</span>
            <h1>Un buen café,<br><em>grandes momentos.</em></h1>
            <p>Disfruta el aroma del café colombiano y comparte una pausa especial en cualquier momento del día.</p>
            <a class="boton" href="#menu">Conoce nuestro menú <span>→</span></a>
        </div>
        <div class="hero-arte" aria-label="Ilustración decorativa de una taza de café">
            <div class="sol"></div>
            <div class="taza">☕</div>
            <div class="grano grano1">✦</div>
            <div class="grano grano2">✦</div>
            <div class="circulo-texto">CAFÉ COLOMBIANO · HECHO CON AMOR ·</div>
        </div>
    </section>

    <section class="nosotros seccion" id="nosotros">
        <div>
            <span class="etiqueta">NUESTRA ESENCIA</span>
            <h2>Pequeños momentos,<br><em>grandes experiencias.</em></h2>
        </div>
        <p>En Café Yopal creemos que un café puede transformar el día. Seleccionamos sabores que celebran la tradición colombiana y los acompañamos con una atención cercana y amable.</p>
    </section>

    <section class="menu seccion" id="menu">
        <div class="titulo-seccion">
            <div>
                <span class="etiqueta">PREPARADOS PARA TI</span>
                <h2>Nuestro menú</h2>
            </div>
            <p>Sabores para disfrutar sin afán.</p>
        </div>
        <div class="productos">
            <?php foreach ($productos as $producto): ?>
                <article class="producto">
                    <div class="producto-icono"><?= e($producto["icono"]) ?></div>
                    <div>
                        <h3><?= e($producto["nombre"]) ?></h3>
                        <p><?= e($producto["descripcion"]) ?></p>
                    </div>
                    <strong>$<?= number_format($producto["precio"], 0, ",", ".") ?></strong>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="contacto seccion" id="contacto">
        <div class="contacto-info">
            <span class="etiqueta">HABLEMOS</span>
            <h2>¿Se te antojó<br><em>un buen café?</em></h2>
            <p>Escríbenos tus preguntas o comentarios. Será un gusto atenderte.</p>
            <div class="dato">⌖ &nbsp; Yopal, Casanare · Colombia</div>
            <div class="dato">✉ &nbsp; hola@cafeyopal.com</div>
        </div>

        <form class="formulario" method="POST" action="#contacto">
            <h3>Envíanos un mensaje</h3>
            <?php if ($mensaje !== ""): ?>
                <div class="alerta <?= e($tipoMensaje) ?>" role="status"><?= $mensaje ?></div>
            <?php endif; ?>
            <label for="nombre">Nombre completo</label>
            <input id="nombre" name="nombre" type="text" placeholder="Tu nombre" required maxlength="80">
            <label for="correo">Correo electrónico</label>
            <input id="correo" name="correo" type="email" placeholder="tunombre@correo.com" required maxlength="120">
            <label for="consulta">Mensaje</label>
            <textarea id="consulta" name="consulta" rows="4" placeholder="¿En qué podemos ayudarte?" required maxlength="1000"></textarea>
            <button class="boton" type="submit">Enviar mensaje <span>→</span></button>
        </form>
    </section>
</main>

<footer>
    <a class="marca" href="#inicio">☕ CAFÉ <b>YOPAL</b></a>
    <p>© <?= date("Y") ?> Café Yopal. Proyecto académico desarrollado con PHP.</p>
    <a href="#inicio">Volver arriba ↑</a>
</footer>
</body>
</html>
