<?php

namespace App\Controller;

use App\Entity\Producto;
use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/products')]
class ProductController extends AbstractController
{
    public function __construct(
        private readonly ProductService $productService
    ) {
    }

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $products = $this->productService->getAll();

        return $this->json($products);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $product = $this->productService->getById($id);

        if (!$product) {
            return $this->json([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
        }

        return $this->json($product);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $product = new Producto();

        $product->setNombre($data['nombre'] ?? '');
        $product->setDescripcion($data['descripcion'] ?? null);
        $product->setSku($data['sku'] ?? '');
        $product->setPrecio($data['precio'] ?? 0);
        $product->setCantidad($data['cantidad'] ?? 0);
        $product->setActivo(true);
        $product->setCreatedAt(new \DateTimeImmutable());
        $product->setUpdatedAt(new \DateTimeImmutable());

        $this->productService->create($product);

        return $this->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'data' => $product
        ], 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $product = $this->productService->getById($id);

        if (!$product) {
            return $this->json([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
        }

        $data = json_decode($request->getContent(), true);

        $product->setNombre($data['nombre'] ?? $product->getNombre());
        $product->setDescripcion($data['descripcion'] ?? $product->getDescripcion());
        $product->setSku($data['sku'] ?? $product->getSku());
        $product->setPrecio($data['precio'] ?? $product->getPrecio());
        $product->setCantidad($data['cantidad'] ?? $product->getCantidad());
        $product->setUpdatedAt(new \DateTimeImmutable());

        $this->productService->update($product);

        return $this->json([
            'success' => true,
            'message' => 'Product updated successfully.',
            'data' => $product
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $product = $this->productService->getById($id);

        if (!$product) {
            return $this->json([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
        }

        $this->productService->delete($product);

        return $this->json([
            'success' => true,
            'message' => 'Product deleted successfully.'
        ]);
    }
}