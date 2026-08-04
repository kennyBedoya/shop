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

