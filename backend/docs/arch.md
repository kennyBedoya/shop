## Pasos Creacion de componente
1. Analizar el requerimiento
        ↓
2. Diseñar la base de datos
        ↓
3. Crear la entidad
        ↓
4. Crear la migración
        ↓
5. Ejecutar la migración
        ↓
6. Crear Repository
        ↓
7. Crear Service
        ↓
8. Crear Controller
        ↓
9. Validaciones
        ↓
10. Pruebas con Postman

## Arquitectura

src/
│
├── Controller/
│      ProductController.php
│
├── Service/
│      ProductService.php
│
├── Repository/
│      ProductRepository.php
│
├── Entity/
│      Product.php
│
├── DTO/
│      Product/
│            CreateProductRequest.php
│            UpdateProductRequest.php
│            ProductResponse.php
│
├── Exception/
│
└── Enum/

## Identify Doctrine

composer show doctrine/orm

## Create entity

php bin/console make:entity Producto

## Create Migration

php bin/console make:migration

## Run migrations

php bin/console doctrine:migrations:migrate

## Create Controller

php bin/console make:controller ProductController

## Request flow

HTTP Request
      │
      ▼
ProductController
      │
      ▼
ProductService
      │
      ▼
ProductRepository
      │
      ▼
PostgreSQL