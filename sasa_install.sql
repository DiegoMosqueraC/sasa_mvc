-- ============================================================
--  sasa_install.sql — SASA v2.0
--  Ejecuta este archivo en phpMyAdmin o tu cliente MySQL.
--  Luego abre: http://localhost/sasa/instalar.php
--  para que las contraseñas queden con hash correcto.
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;

DROP DATABASE IF EXISTS sasa_db;
CREATE DATABASE sasa_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sasa_db;

-- ── sedes ────────────────────────────────────────────────────
CREATE TABLE sedes (
    id_sede INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre  VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

INSERT INTO sedes (nombre) VALUES ('Cúcuta'), ('Ocaña');

-- ── jornadas ─────────────────────────────────────────────────
CREATE TABLE jornadas (
    id_jornada INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(40) NOT NULL
) ENGINE=InnoDB;

INSERT INTO jornadas (nombre) VALUES ('Diurna'),('Nocturna'),('Distancia'),('Virtual');

-- ── programas ────────────────────────────────────────────────
CREATE TABLE programas (
    id_programa INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo      VARCHAR(20)  NOT NULL,
    nombre      VARCHAR(120) NOT NULL,
    id_sede     INT UNSIGNED NOT NULL,
    FOREIGN KEY (id_sede) REFERENCES sedes(id_sede)
) ENGINE=InnoDB;

INSERT INTO programas (codigo, nombre, id_sede) VALUES
('107861','Ingeniería de Software',1),
('107860','Tecnología en Desarrollo de Software',1),
('107859','Especialización en Gestión Pública',1),
('107858','Técnica Profesional en Soporte Informático',1),
('91388', 'Diseño Gráfico',1),
('107156','Tecn. en Gestión de Contenidos Gráficos Publicitarios',1),
('91390', 'Técnica Profesional en Producción Gráfica',1),
('90604', 'Técnica Profesional en Operaciones Logísticas',1),
('90605', 'Tecnología en Gestión Logística Empresarial',1),
('169',   'Profesional en Administración Logística Internacional',1),
('54348', 'Técnica Profesional en Procesos Contables Presencial',1),
('53508', 'Tecnología en Gestión Financiera Presencial',1),
('54738', 'Administración Financiera Presencial',1),
('116880','Administración de Negocios Internacionales Presencial',1),
('157',   'Técnica Profesional en Procesos de Diseño de Modas',1),
('53509', 'Tecnología en Gestión de Diseño de Modas',1),
('159',   'Profesional en Diseño y Adm. de Negocios de la Moda',1),
('102041','Diseño Gráfico Ocaña',2),
('127788','Tecn. en Gestión de Contenidos Gráficos Publicitarios Ocaña',2),
('102515','Administración Financiera Ocaña',2),
('102517','Tecn. en Gestión de Negocios Internacionales Ocaña',2),
('102518','Administración de Negocios Internacionales Ocaña',2);

-- ── tipos_solicitud ──────────────────────────────────────────
CREATE TABLE tipos_solicitud (
    id_tipo     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_tipo VARCHAR(80)  NOT NULL,
    descripcion VARCHAR(200)
) ENGINE=InnoDB;

INSERT INTO tipos_solicitud (nombre_tipo, descripcion) VALUES
('Cancelación de semestre',        'Cancela el período académico completo en curso'),
('Curso dirigido',                 'Solicita un curso con acompañamiento personalizado'),
('Cancelación de asignaturas',     'Cancela materias específicas del período'),
('Cambio de jornada',              'Cambia el horario de estudio diurna/nocturna/etc'),
('Transferencia interna',          'Traslado entre programas de la misma institución'),
('Examen de validación por suficiencia','Valida conocimientos sin cursar la asignatura'),
('Reingreso',                      'Retoma estudios después de un retiro temporal'),
('Matrícula mínima de créditos',   'Solicita matrícula reducida por situación especial'),
('Traslado de sede',               'Cambia de sede Cúcuta a Ocaña o viceversa'),
('Pago de créditos adicionales',   'Solicitud para créditos fuera del plan regular'),
('Constancia de estudio',          'Certifica que el solicitante es estudiante activo'),
('Certificado de notas',           'Documento oficial con calificaciones obtenidas'),
('Otra',                           'Otro trámite académico no listado anteriormente');

-- ── administradores ──────────────────────────────────────────
-- Contraseña temporal: se sobreescribe con hash correcto desde instalar.php
CREATE TABLE administradores (
    id_admin   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(80)  NOT NULL,
    correo     VARCHAR(120) NOT NULL UNIQUE,
    usuario    VARCHAR(40)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    rol        ENUM('superadmin','admin','soporte') NOT NULL DEFAULT 'admin',
    activo     TINYINT(1)   NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO administradores (nombre, correo, usuario, password, rol) VALUES
('Administrador SASA',  'admin@sasa.edu.co',    'admin',    'PENDIENTE_HASH', 'superadmin'),
('María Secretaría',    'maria.s@sasa.edu.co',  'maria_s',  'PENDIENTE_HASH', 'admin'),
('Carlos Registro',     'carlos.r@sasa.edu.co', 'carlos_r', 'PENDIENTE_HASH', 'admin');

-- ── estudiantes ──────────────────────────────────────────────
CREATE TABLE estudiantes (
    id_estudiante  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    documento      VARCHAR(20)  NOT NULL UNIQUE,
    tipo_documento ENUM('CC','TI','Pasaporte','CE') NOT NULL DEFAULT 'CC',
    nombres        VARCHAR(80)  NOT NULL,
    apellidos      VARCHAR(80)  NOT NULL,
    correo         VARCHAR(120) NOT NULL UNIQUE,
    telefono       VARCHAR(20),
    id_programa    INT UNSIGNED NOT NULL,
    id_sede        INT UNSIGNED NOT NULL,
    id_jornada     INT UNSIGNED NOT NULL,
    semestre       TINYINT UNSIGNED NOT NULL DEFAULT 1,
    password       VARCHAR(255) NOT NULL,
    activo         TINYINT(1)   NOT NULL DEFAULT 1,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_programa) REFERENCES programas(id_programa),
    FOREIGN KEY (id_sede)     REFERENCES sedes(id_sede),
    FOREIGN KEY (id_jornada)  REFERENCES jornadas(id_jornada)
) ENGINE=InnoDB;

INSERT INTO estudiantes (documento,tipo_documento,nombres,apellidos,correo,telefono,id_programa,id_sede,id_jornada,semestre,password) VALUES
('1098001','CC','Carlos Andrés', 'Rodríguez Peña',   'carlos.rodriguez@correo.edu','3001234567',1,1,1,5,'PENDIENTE_HASH'),
('1087342','CC','María Elena',   'López Suárez',     'm.lopez@correo.edu',         '3012345678',5,1,2,3,'PENDIENTE_HASH'),
('1093871','CC','Javier Eduardo','Suárez Cárdenas',  'j.suarez@correo.edu',        '3023456789',2,1,1,4,'PENDIENTE_HASH'),
('1076543','CC','Laura Milena',  'Cárdenas Torres',  'l.cardenas@correo.edu',      '3034567890',13,1,3,6,'PENDIENTE_HASH'),
('1065231','CC','Andrés Felipe', 'Pinto Morales',    'a.pinto@correo.edu',         '3045678901',1,2,1,7,'PENDIENTE_HASH'),
('1054892','CC','Diana Carolina','Ruiz Vargas',      'd.ruiz@correo.edu',          '3056789012',18,2,2,2,'PENDIENTE_HASH'),
('1043761','CC','Pedro Pablo',   'Morales Díaz',     'p.morales@correo.edu',       '3067890123',14,1,4,4,'PENDIENTE_HASH'),
('1032450','CC','Valentina',     'Torres Ríos',      'v.torres@correo.edu',        '3078901234',9,1,1,3,'PENDIENTE_HASH'),
('1021339','CC','Santiago',      'Gómez Herrera',    's.gomez@correo.edu',         '3089012345',1,1,1,8,'PENDIENTE_HASH'),
('1010228','CC','Camila',        'Jiménez Ortiz',    'c.jimenez@correo.edu',       '3090123456',6,1,2,2,'PENDIENTE_HASH');

-- ── solicitudes ──────────────────────────────────────────────
CREATE TABLE solicitudes (
    id_solicitud        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_estudiante       INT UNSIGNED NOT NULL,
    id_tipo             INT UNSIGNED NOT NULL,
    descripcion         TEXT,
    estado              ENUM('pendiente','en_revision','resuelta','rechazada') NOT NULL DEFAULT 'pendiente',
    archivo_adjunto     VARCHAR(255),
    fecha_creacion      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_estudiante) REFERENCES estudiantes(id_estudiante) ON DELETE CASCADE,
    FOREIGN KEY (id_tipo)       REFERENCES tipos_solicitud(id_tipo)
) ENGINE=InnoDB;

INSERT INTO solicitudes (id_estudiante,id_tipo,descripcion,estado,fecha_creacion) VALUES
(1,  1,  'Solicito cancelación del semestre por motivos de salud, adjunto certificado médico.',     'pendiente',   '2026-04-10 09:15:00'),
(2,  12, 'Requiero certificado de notas para trámite de beca.',                                     'resuelta',    '2026-04-05 10:30:00'),
(3,  2,  'Necesito curso dirigido de Matemáticas II por conflicto de horario.',                     'en_revision', '2026-04-12 11:00:00'),
(4,  7,  'Solicito reingreso al programa tras retiro voluntario en 2025-2.',                        'pendiente',   '2026-04-13 14:20:00'),
(5,  4,  'Solicito cambio de jornada de diurna a nocturna por razones laborales.',                 'rechazada',   '2026-04-14 08:45:00'),
(6,  11, 'Constancia de estudio para proceso de crédito bancario.',                                 'pendiente',   '2026-04-14 15:30:00'),
(7,  3,  'Cancelación de Cálculo Diferencial y Álgebra Lineal por carga académica excesiva.',      'resuelta',    '2026-04-13 09:00:00'),
(8,  9,  'Solicito traslado de sede Cúcuta a Ocaña por cambio de residencia familiar.',            'en_revision', '2026-04-12 16:10:00'),
(9,  5,  'Transferencia interna de Ingeniería de Software a Tecnología en Desarrollo de Software.','pendiente',   '2026-04-15 10:00:00'),
(10, 12, 'Certificado de notas del período 2025-2 para proceso de intercambio.',                   'resuelta',    '2026-04-08 11:30:00'),
(1,  11, 'Constancia de estudio para trámite de visa.',                                             'resuelta',    '2026-03-22 09:00:00'),
(2,  4,  'Cambio de jornada nocturna a virtual por recomendación médica.',                         'en_revision', '2026-03-28 14:00:00'),
(3,  8,  'Matrícula mínima de créditos por situación económica documentada.',                      'resuelta',    '2026-03-15 10:00:00'),
(5,  7,  'Reingreso al programa después de retiro en semestre 2025-1.',                            'resuelta',    '2026-01-08 09:00:00');

-- ── respuestas_solicitud ─────────────────────────────────────
CREATE TABLE respuestas_solicitud (
    id_respuesta      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_solicitud      INT UNSIGNED NOT NULL UNIQUE,
    id_admin          INT UNSIGNED NOT NULL,
    observacion       TEXT,
    estado_final      ENUM('resuelta','rechazada') NOT NULL,
    archivo_respuesta VARCHAR(255),
    fecha_respuesta   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_solicitud) REFERENCES solicitudes(id_solicitud) ON DELETE CASCADE,
    FOREIGN KEY (id_admin)     REFERENCES administradores(id_admin)
) ENGINE=InnoDB;

INSERT INTO respuestas_solicitud (id_solicitud,id_admin,observacion,estado_final,fecha_respuesta) VALUES
(2,  1,'Certificado generado. Retíralo en Registro y Control de 8am a 12pm.',                     'resuelta',  '2026-04-08 11:00:00'),
(5,  2,'Solicitud rechazada. Se requiere aval del director de programa. Vuelve a radicar.',        'rechazada', '2026-04-18 09:30:00'),
(7,  1,'Cancelación de asignaturas procesada para el período 2026-1.',                            'resuelta',  '2026-04-15 14:00:00'),
(10, 2,'Certificado enviado al correo institucional registrado.',                                  'resuelta',  '2026-04-10 09:00:00'),
(11, 1,'Constancia generada con vigencia de 30 días. Disponible en secretaría.',                  'resuelta',  '2026-03-25 10:00:00'),
(13, 3,'Matrícula mínima aprobada para 2026-1 con 9 créditos.',                                   'resuelta',  '2026-03-18 11:30:00'),
(14, 1,'Reingreso aprobado para 2026-1. Dirígete a Registro y Control para formalizar matrícula.','resuelta',  '2026-01-15 14:00:00');

-- ── documentos ───────────────────────────────────────────────
CREATE TABLE documentos (
    id_documento   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_solicitud   INT UNSIGNED NOT NULL,
    nombre_archivo VARCHAR(255) NOT NULL,
    ruta           VARCHAR(255) NOT NULL,
    tipo           VARCHAR(60),
    fecha_subida   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_solicitud) REFERENCES solicitudes(id_solicitud) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── VISTAS ───────────────────────────────────────────────────
CREATE VIEW v_solicitudes AS
SELECT
    s.id_solicitud, s.estado, s.descripcion, s.fecha_creacion, s.fecha_actualizacion,
    e.documento, CONCAT(e.nombres,' ',e.apellidos) AS nombre_estudiante,
    e.correo AS correo_estudiante, p.nombre AS programa,
    se.nombre AS sede, j.nombre AS jornada, e.semestre,
    t.nombre_tipo AS tipo_solicitud,
    r.observacion, r.fecha_respuesta,
    a.nombre AS admin_respuesta
FROM solicitudes s
JOIN estudiantes     e  ON s.id_estudiante = e.id_estudiante
JOIN programas       p  ON e.id_programa   = p.id_programa
JOIN sedes           se ON e.id_sede       = se.id_sede
JOIN jornadas        j  ON e.id_jornada    = j.id_jornada
JOIN tipos_solicitud t  ON s.id_tipo       = t.id_tipo
LEFT JOIN respuestas_solicitud r ON s.id_solicitud = r.id_solicitud
LEFT JOIN administradores      a ON r.id_admin     = a.id_admin;

CREATE VIEW v_reporte_por_tipo AS
SELECT t.nombre_tipo,
    COUNT(s.id_solicitud)            AS total,
    SUM(s.estado='resuelta')         AS resueltas,
    SUM(s.estado='rechazada')        AS rechazadas,
    SUM(s.estado='pendiente')        AS pendientes,
    SUM(s.estado='en_revision')      AS en_revision
FROM tipos_solicitud t
LEFT JOIN solicitudes s ON t.id_tipo = s.id_tipo
GROUP BY t.id_tipo, t.nombre_tipo ORDER BY total DESC;

CREATE VIEW v_reporte_por_sede AS
SELECT se.nombre AS sede,
    COUNT(s.id_solicitud)       AS total,
    SUM(s.estado='resuelta')    AS resueltas,
    SUM(s.estado='pendiente')   AS pendientes
FROM sedes se
JOIN estudiantes e ON se.id_sede       = e.id_sede
JOIN solicitudes s ON e.id_estudiante  = s.id_estudiante
GROUP BY se.id_sede, se.nombre;

CREATE VIEW v_reporte_por_jornada AS
SELECT j.nombre AS jornada, COUNT(s.id_solicitud) AS total
FROM jornadas j
JOIN estudiantes e ON j.id_jornada    = e.id_jornada
JOIN solicitudes s ON e.id_estudiante = s.id_estudiante
GROUP BY j.id_jornada, j.nombre;

CREATE VIEW v_tendencia_mensual AS
SELECT MONTH(fecha_creacion) AS mes_num,
       MONTHNAME(fecha_creacion) AS mes_nombre,
       YEAR(fecha_creacion)  AS anio,
       COUNT(*) AS total
FROM solicitudes
WHERE YEAR(fecha_creacion) = YEAR(CURDATE())
GROUP BY YEAR(fecha_creacion), MONTH(fecha_creacion)
ORDER BY mes_num;

SET foreign_key_checks = 1;

-- ============================================================
-- IMPORTANTE: después de ejecutar este SQL, abre en el
-- navegador:  http://localhost/sasa/instalar.php
-- para activar las contraseñas correctamente.
-- ============================================================
