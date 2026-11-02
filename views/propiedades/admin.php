<main class="contenedor seccion">
    <h1>Administrador de bienes raices</h1>
    <?php
    if($resultado) {
        $codigo = intval($resultado);
        $mensaje = mostrarNotificacion($codigo);
        if($mensaje) {
            $tipoAlerta = in_array($codigo, [4, 5], true) ? 'error' : 'exito'; ?>
            <p class="alerta <?php echo s($tipoAlerta); ?>"><?php echo s($mensaje); ?></p>
        <?php }
    } ?> 
     

    
    <a href="/propiedades/crear" class="boton boton-verde">Nueva propiedad </a>
    <a href="/vendedores/crear" class="boton boton-amarillo">Nuevo vendedor</a>
    <h2>Propiedades</h2>
        <table class="propiedades">
            <thead>
                <tr>
                    <th>IDs</th>
                    <th>Titulo</th>
                    <th>Imagen</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody> <!--Mostrar los resultados-->
                <?php foreach( $propiedades as $propiedad ): ?>
                    <tr>
                        <td><?php echo s($propiedad->id) ?></td>
                        <td><?php echo s($propiedad->titulo) ?></td>
                        <td><img src="/imagenes/<?php echo s($propiedad->imagen) ?>" class="imagen-tabla" alt="<?php echo s($propiedad->titulo); ?>" /></td>
                        <td> $ <?php echo s($propiedad->precio) ?></td>
                        <td>
                            <form method="POST" class="w-100" action="/propiedades/eliminar">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="id" value="<?php echo s($propiedad->id); ?>">
                                <input type="hidden" name="tipo" value="propiedad">
                                <input type="submit" class="boton-rojo-block" value="Eliminar">
                            </form>
                            
                            <a href="/propiedades/actualizar?id=<?php echo s($propiedad->id); ?>" class="boton-amarillo-block">Actualizar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Vendedores</h2>
        <table class="propiedades">
            <thead>
                <tr>
                    <th>IDs</th>
                    <th>Nombre</th>
                    <th>Telefono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody> <!--Mostrar los resultados-->
                <?php foreach( $vendedores as $vendedor ): ?>
                    <tr>
                        <td><?php echo s($vendedor->id) ?></td>
                        <td><?php echo s($vendedor->nombre . " " . $vendedor->apellido) ?></td>
                        <td><?php echo s($vendedor->telefono) ?></td>
                        <td>
                            <form method="POST" class="w-100" action="/vendedores/eliminar">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="id" value="<?php echo s($vendedor->id); ?>">
                                <input type="hidden" name="tipo" value="vendedor">
                                <input type="submit" class="boton-rojo-block" value="Eliminar">
                            </form>
                            
                            <a href="/vendedores/actualizar?id=<?php echo s($vendedor->id); ?>" class="boton-amarillo-block">Actualizar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
</main>