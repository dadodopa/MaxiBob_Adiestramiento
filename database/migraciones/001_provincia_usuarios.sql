SET @agregar_provincia = IF(
  EXISTS (
    SELECT 1 FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuarios' AND COLUMN_NAME = 'provincia'
  ),
  'DO 0',
  'ALTER TABLE usuarios ADD COLUMN provincia VARCHAR(100) NULL AFTER ciudad'
);
PREPARE migracion_provincia FROM @agregar_provincia;
EXECUTE migracion_provincia;
DEALLOCATE PREPARE migracion_provincia;

UPDATE usuarios
SET provincia = CASE TRIM(ciudad)
  WHEN 'Bilbao' THEN 'Bizkaia'
  WHEN 'O Grove' THEN 'Pontevedra'
  ELSE TRIM(ciudad)
END
WHERE rol = 'adiestrador' AND provincia IS NULL
  AND TRIM(ciudad) IN ('Alicante', 'Bilbao', 'Madrid', 'Málaga', 'O Grove', 'Sevilla', 'Valencia', 'Valladolid', 'Zaragoza');
