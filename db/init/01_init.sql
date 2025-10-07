CREATE TABLE IF NOT EXISTS pacientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  apellido VARCHAR(50) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE
);

INSERT INTO pacientes (nombre, apellido, email) VALUES
  ('Ana', 'García', 'ana.garcia@example.com'),
  ('Luis', 'Pérez', 'luis.pérez@example.com'),
  ('María', 'López', 'maria.lopez@example.com')
ON DUPLICATE KEY UPDATE email = VALUES(email);
