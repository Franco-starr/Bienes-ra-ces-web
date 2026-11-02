<main class="contenedor seccion">
        <h1>Registrar vendedor</h1>

        <a href="/admin" class="boton boton-verde">Volver </a>

        <?php foreach($errores as $error):?>
            <div class="alerta error">
                <?php echo s($error); ?>
            </div>
        <?php endforeach; ?>
        
        <form class="formulario" method="POST">
            <?php echo csrfField(); ?>
            <?php
            include __DIR__ . '/formulario.php'; 
            ?>

            <input type="submit" value="Registrar vendedor" class="boton boton-verde">
        </form>
</main>