-- Migración para bases de datos ya creadas.
-- No es necesario ejecutarla en una instalación nueva: los dumps de
-- sql/bienes_raices/ ya usan utf8mb4 y la columna password ampliada.

ALTER DATABASE `bienes_raices`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

ALTER TABLE `vendedores`
    CONVERT TO CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

ALTER TABLE `propiedades`
    CONVERT TO CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

ALTER TABLE `usuario`
    CONVERT TO CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

ALTER TABLE `usuario`
    MODIFY `email` VARCHAR(100) DEFAULT NULL,
    MODIFY `password` VARCHAR(255) DEFAULT NULL;

-- Evita que se registren dos usuarios con el mismo email.
ALTER TABLE `usuario`
    ADD UNIQUE KEY `email_unique` (`email`);
