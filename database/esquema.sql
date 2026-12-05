-- CanEduca · base de datos mínima (MVP)
-- Compatible con MySQL 8.0.16+ / InnoDB / utf8mb4.
-- 7 tablas: usuarios, perros, servicios, horarios, reservas, razas, articulos.
-- Las preguntas del cuestionario se definen en PHP.
-- Los resultados se calculan al instante; no es obligatorio almacenarlos.

CREATE DATABASE IF NOT EXISTS maxnbob
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE maxnbob;

CREATE TABLE usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('dueno','adiestrador') NOT NULL DEFAULT 'dueno',
  ciudad VARCHAR(100) NULL,
  provincia VARCHAR(100) NULL
) ENGINE=InnoDB;

CREATE TABLE perros (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT UNSIGNED NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  raza VARCHAR(100) NULL,
  fecha_nacimiento DATE NULL,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- Cada fila es la oferta de UN adiestrador, con SU precio y SU duración.
-- No necesitamos tabla catálogo compartido ni tabla N:M.
CREATE TABLE servicios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  adiestrador_id INT UNSIGNED NOT NULL,
  nombre VARCHAR(120) NOT NULL,
  descripcion TEXT NULL,
  precio DECIMAL(10,2) NOT NULL,
  duracion_minutos SMALLINT UNSIGNED NOT NULL DEFAULT 60,
  activo BOOLEAN NOT NULL DEFAULT TRUE,
  FOREIGN KEY (adiestrador_id) REFERENCES usuarios(id),
  CHECK (precio >= 0),
  CHECK (duracion_minutos > 0),
  INDEX idx_servicios_profesional (adiestrador_id, activo)
) ENGINE=InnoDB;

-- Horario semanal recurrente. 1=lunes, 7=domingo.
-- Un profesional puede tener 2 franjas en un día (mañana y tarde).
CREATE TABLE horarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  adiestrador_id INT UNSIGNED NOT NULL,
  dia_semana TINYINT UNSIGNED NOT NULL,
  hora_inicio TIME NOT NULL,
  hora_fin TIME NOT NULL,
  FOREIGN KEY (adiestrador_id) REFERENCES usuarios(id),
  CHECK (dia_semana BETWEEN 1 AND 7),
  CHECK (hora_fin > hora_inicio),
  UNIQUE KEY uq_franja (adiestrador_id, dia_semana, hora_inicio, hora_fin)
) ENGINE=InnoDB;

CREATE TABLE reservas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT UNSIGNED NOT NULL,
  perro_id INT UNSIGNED NOT NULL,
  servicio_id INT UNSIGNED NOT NULL,
  fecha_inicio DATETIME NOT NULL,
  fecha_fin DATETIME NOT NULL,
  precio_acordado DECIMAL(10,2) NOT NULL,
  estado ENUM('pendiente','confirmada','cancelada','completada')
    NOT NULL DEFAULT 'pendiente',
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  FOREIGN KEY (perro_id) REFERENCES perros(id),
  FOREIGN KEY (servicio_id) REFERENCES servicios(id),
  CHECK (fecha_fin > fecha_inicio),
  CHECK (precio_acordado >= 0),
  INDEX idx_reservas_inicio (fecha_inicio, fecha_fin, estado),
  INDEX idx_reservas_servicio (servicio_id, fecha_inicio)
) ENGINE=InnoDB;

-- Escala de 1 a 3. Son atributos orientativos documentados,
-- nunca determinan por sí solos el comportamiento de cada perro.
CREATE TABLE razas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL UNIQUE,
  descripcion TEXT NULL,
  actividad TINYINT UNSIGNED NOT NULL,
  experiencia_minima TINYINT UNSIGNED NOT NULL,
  adaptacion_piso TINYINT UNSIGNED NOT NULL,
  CHECK (actividad BETWEEN 1 AND 3),
  CHECK (experiencia_minima BETWEEN 1 AND 3),
  CHECK (adaptacion_piso BETWEEN 1 AND 3)
) ENGINE=InnoDB;

CREATE TABLE articulos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  autor_id INT UNSIGNED NOT NULL,
  titulo VARCHAR(180) NOT NULL,
  contenido TEXT NOT NULL,
  fecha_publicacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (autor_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- NOTAS DE INTEGRIDAD QUE DEBE VALIDAR PHP:
-- 1. Un servicio pertenece a un usuario con rol='adiestrador'.
-- 2. Horarios pertenecen a usuarios con rol='adiestrador', sin franjas superpuestas.
-- 3. El perro de una reserva pertenece al usuario que reserva.
-- 4. El horario elegido encaja por completo en una franja del profesional.
-- 5. No existen reservas pendientes/confirmadas que se solapen para ese profesional.
--    Comprobarlo dentro de una transacción bloqueando la fila del adiestrador
--    (SELECT id FROM usuarios WHERE id=? FOR UPDATE), después comprobar
--    solapamiento con reservas + servicios y crear la nueva reserva.
-- 6. Precio_acordado y fecha_fin se calculan en el servidor a partir del
--    servicio, no de campos enviados por el navegador.
-- 7. Usar password_hash() y password_verify() para contraseñas de usuarios.
-- 8. Las vacaciones/bloqueos de fechas concretas están fuera del MVP.
-- 9. Si los artículos deben publicarlos únicamente los profesionales,
--    comprobar el rol al crear/editar desde PHP.

-- Datos de prueba del cuestionario: perfiles FICTICIOS sin nombres de razas reales.
INSERT INTO razas
  (nombre, descripcion, actividad, experiencia_minima, adaptacion_piso)
VALUES
  ('Perfil de raza A', 'Perfil ilustrativo de actividad alta.', 3, 2, 3),
  ('Perfil de raza B', 'Perfil ilustrativo de actividad media.', 2, 1, 3),
  ('Perfil de raza C', 'Perfil ilustrativo para mayor experiencia.', 3, 3, 1);
