<div class="contenedor-anuncios">
    <?php foreach($propiedades as $propiedad){ ?>
    <div class="anuncios" data-cy='anuncio'>
        
        <img loading="lazy" src="/imagenes/<?php echo s($propiedad->imagen); ?>" alt="<?php echo s($propiedad->titulo); ?>">
        
        <div class="contenido-anuncios">
            <h3><?php echo s($propiedad->titulo); ?></h3>
            <?php if($propiedad->nombreVendedor() !== ''): ?>
                <p class="vendedor">Vendedor: <?php echo s($propiedad->nombreVendedor()); ?></p>
            <?php endif; ?>
            <p><?php echo s($propiedad->descripcion); ?></p>
            <p class="precio">$ <?php echo s($propiedad->precio); ?></p>
            <ul class="iconos-caracteristicas">
                <li>
                    <img class="iconos" loading="lazy" src="/build/img/icono_wc.svg" alt="icono wc">
                    <p><?php echo s($propiedad->wc); ?></p>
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

            <a data-cy="enlace-propiedad" href="/propiedad?id=<?php echo s($propiedad->id); ?>" class="boton boton-amarillo-block">Ver Propiedad</a>
        </div><!--contenido anuncio-->
    </div><!--anuncio-->
    <?php } ?>
</div><!--.contenedor-anuncios-->
