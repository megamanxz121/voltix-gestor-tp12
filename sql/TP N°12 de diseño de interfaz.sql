CREATE DATABASE IF NOT EXISTS voltix_gestor_tp12;
USE voltix_gestor_tp12;

CREATE TABLE IF NOT EXISTS tareas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  estado VARCHAR(40) NOT NULL DEFAULT 'Pendiente',
  fecha_entrega DATE NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tareas (titulo, estado, fecha_entrega) VALUES
('Configurar repositorio GitHub', 'Completado', '2026-12-05'),
('Desplegar servicio web en Render', 'En progreso', '2026-12-08');