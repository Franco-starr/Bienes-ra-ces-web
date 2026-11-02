 <main class="contenedor seccion">
    <h1>Actualizar Vendedor</h1>

     <?php foreach($errores as $error):?>
            <div class="alerta error">
                <?php echo s($error); ?>
            </div>
        <?php endforeach; ?>

        <a href="/admin" class="boton boton-verde">Volver </a>

    <form class="formulario" method="POST">
    <?php echo csrfField(); ?>

    <?php include __DIR__ . '/formulario.php'; ?>
    <input type="submit" value="Actualizar Vendedor" class="boton boton-verde">
    </form>
 </main>