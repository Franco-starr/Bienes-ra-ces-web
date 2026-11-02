
<fieldset>
    <legend>Informacion general</legend>

    <label for="titulo">Titulo</label>
    <input type="text" id="titulo" name="propiedad[titulo]" placeholder="Ttulo Propiedad" value="<?php echo s($propiedad->titulo); ?>">
        
    <label for="precio">precio</label>
    <input 
    type="number" 
    id="precio" 
    name="propiedad[precio]" 
    placeholder="Precio Propiedad" 
    value="<?php echo s($propiedad->precio); ?>">

    <label for="Imagen">Imagen</label>
    <input type="file" id="imagen" accept="image/jpeg, image/png, image/webp" name="propiedad[imagen]">
    <?php if($propiedad->imagen): ?>
        <img src="/imagenes/<?php echo s($propiedad->imagen); ?>" class="imagen-small" alt="<?php echo s($propiedad->titulo); ?>">
    <?php endif; ?>
            
                <label for="descripcion">Descripcion</label>
                <textarea id="descripcion" name="propiedad[descripcion]"><?php echo s($propiedad->descripcion); ?></textarea>
            </fieldset>

            <fieldset>
                <legend>Informacion Propiedad</legend>

                <label for="habitaciones">Habitaciones: </label>
                <input type="number" id="habitaciones" name="propiedad[habitaciones]" placeholder="Ej: 3" min="1" max="9" value="<?php echo s($propiedad->habitaciones); ?>">
                
                <label for="wc">Baños: </label>
                <input type="number" id="wc" name="propiedad[wc]" placeholder="Ej: 3" min="1" max="9" value="<?php echo s($propiedad->wc); ?>">

                <label for="estacionamiento">Estacionamiento: </label>
                <input type="number" id="estacionamiento" name="propiedad[estacionamiento]" placeholder="Ej: 3" min="1" max="9" value="<?php echo s($propiedad->estacionamiento); ?>">
        
            </fieldset>
            
            <fieldset>
                <legend>Vendedor</legend>

                <label for="vendedor">Vendedor</label>
                <select name="propiedad[vendedorId]" id="vendedor">
                    <option value="">--- Seleccione ---</option>
                    <?php foreach($vendedores as $vendedor): ?>
                        <option <?php echo (string) $propiedad->vendedorId === (string) $vendedor->id ? 'selected' : ''; ?> value="<?php echo s($vendedor->id); ?>"> <?php echo s($vendedor->nombre) ." ". s($vendedor->apellido); ?> </option>
                    <?php endforeach; ?>
                </select>
            </fieldset>