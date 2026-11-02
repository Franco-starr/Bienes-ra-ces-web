<?php
    $auth = $_SESSION['login'] ?? false;

    if(!isset($inicio)) {
        $inicio = false;
    }
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienes raices</title>
    <link rel="stylesheet" href="/build/css/app.css">
</head>
<body>

    <header class="header <?php echo $inicio ? 'inicio' : ''; ?>">
        <div class="contenedor contenido-header">
            <div class="barra">
                <a href="/"><img src="/build/img/logo.svg" alt="logotipo"/></a>

                <div class="mobile-menu">
                    <img src="/build/img/barras.svg" alt="icono-menu">
                </div>

                <div class="derecha">
                    <img class="dark-mode-boton" src="/build/img/dark-mode.svg" alt="activar modo oscuro">
                    <nav data-cy="navegacion-header" class="navegacion">
                        <a href="/nosotros">Nosotros</a>
                        <a href="/propiedades">Propiedades</a>
                        <a href="/blog">Blog</a>
                        <a href="/contacto">Contacto</a>
                        <?php if($auth): ?>
                            <a href="/admin">Admin</a>
                            <form method="POST" action="/logout" class="form-logout">
                                <?php echo csrfField(); ?>
                                <button type="submit" class="boton-logout">Cerrar sesión</button>
                            </form>
                        <?php endif; ?>
                    </nav>
                </div>

            </div>
            <?php if ($inicio) :?>
         <h1 data-cy='heading-sitio'>Venta de casas y departamentos Exclusivos de lujo</h1>
            <?php endif; ?>
        </div> <!--Cierre de la barra-->


    </header>
<?php
    echo $contenido;
?>

    <footer class="footer seccion">
        <div class="contenedor contenido-footer">
            <nav data-cy="navegacion-footer" class="navegacion">
                <a href="/nosotros">Nosotros</a>
                        <a href="/propiedades">Propiedades</a>
                        <a href="/blog">Blog</a>
                        <a href="/contacto">Contacto</a>
            </nav>
        </div>

        <p data-cy="copyright" class="copyright">Todos los derechos Reservados <?php echo date('Y') ?> &copy;</p>
    </footer>
    <script src="/build/js/bundle.min.js"></script>

</body>
</html>
