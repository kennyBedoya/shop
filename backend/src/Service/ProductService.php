<?php

namespace App\Service;

use App\Entity\Producto;
use App\Repository\ProductoRepository;
use Doctrine\ORM\EntityManagerInterface;

class ProductService
{
    public function __construct(
        private readonly ProductoRepository $productRepository,
        private readonly EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Obtiene todos los productos.
     */
    public function getAll(): array
    {
        return $this->productRepository->findAll();
    }

    /**
     * Busca un producto por su ID.
     */
    public function getById(int $id): ?Producto
    {
        return $this->productRepository->find($id);
    }

    /**
     * Crea un nuevo producto.
     */
    public function create(Producto $product): Producto
    {
        $this->entityManager->persist($product);
        $this->entityManager->flush();

        return $product;
    }

    /**
     * Actualiza un producto existente.
     */
    public function update(Producto $product): Producto
    {
        $product->setUpdatedAt(new \DateTimeImmutable());

        $this->entityManager->flush();

        return $product;
    }

    /**
     * Elimina un producto.
     */
    public function delete(Producto $product): void
    {
        $this->entityManager->remove($product);
        $this->entityManager->flush();
    }
}