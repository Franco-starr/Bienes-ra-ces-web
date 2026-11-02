<main class="contenedor seccion contenido-centrado">
        <h1 data-cy="titulo-propiedad"><?php echo s($propiedad->titulo); ?></h1>
        <picture>
            <img loading="lazy" src="/imagenes/<?php echo s($propiedad->imagen); ?>" alt="<?php echo s($propiedad->titulo); ?>">
        </picture>
        <div class="resumen-propiedad">
            <p class="precio">$<?php echo s($propiedad->precio); ?></p>
            <ul class="iconos-caracteristicas">
                <li>
                    <img class="iconos" loading="lazy" src="/build/img/icono_wc.svg" alt="icono wc">
                    <p> <?php echo s($propiedad->wc); ?></p>
                </li>
                <li>
                    <img class="iconos" loading="lazy" src="/build/img/icono_estacionamiento.svg" alt="icono estacionamiento">
                    <p><?php echo s($propiedad->estacionamiento); ?></p>
                </li>
                <li>
                    <img class="iconos" loading="lazy" src="/build/img/icono_dormitorio.svg" alt="icono habitaciones">
                    <p><?php echo s($propiedad->habitaciones); ?></p>
                </li>
            </ul>
            <p>
                <?php echo nl2br(s($propiedad->descripcion)); ?>
            </p>
            <?php if($propiedad->nombreVendedor() !== ''): ?>
                <p class="vendedor-propiedad">Vendedor: <?php echo s($propiedad->nombreVendedor()); ?></p>
            <?php endif; ?>
        </div>
    </main>
