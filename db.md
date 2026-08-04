## Create Database

php bin/console doctrine:database:create

## Create table user

CREATE TABLE public.usuarios (
	id int8 NULL,
	nombre varchar NULL,
	clave_hash varchar(255) NULL,
	email varchar(255) NULL,
	created_at timestamp NULL
);


## Create table products

CREATE TABLE public.productos (
	id uuid NULL,
	nombre varchar(150) NULL,
	desripcion text NULL,
	sku varchar(150) NULL,
	precio decimal(10, 2) NULL,
	cantidad integer NULL,
	activo boolean NULL,
	created_at timestamp NULL,
	updated_at timestamp NULL
);

## user data

INSERT INTO usuarios (nombre, email, password_hash)
VALUES (
    'Kenny',
    'kenny@example.com',
    '$2y$10$ejemploDeHash'
);

## product data

CREATE TABLE productos (
    id BIGSERIAL PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio NUMERIC(10,2) NOT NULL CHECK (precio >= 0),
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    categoria VARCHAR(100),
    activo BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO productos (nombre, descripcion, precio, stock, categoria)
VALUES
('Manzana Roja', 'Manzana fresca de alta calidad', 2500.00, 100, 'Frutas'),
('Banano', 'Banano maduro', 1800.00, 150, 'Frutas'),
('Naranja', 'Naranja dulce', 2200.00, 80, 'Frutas');