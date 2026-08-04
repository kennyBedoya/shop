<template>
  <div>
    <h1>Productos</h1>

    <button @click="crearProducto">
      Crear producto de prueba
    </button>

    <hr>

    <button @click="loadProducts">
      Actualizar lista
    </button>

    <pre>{{ products }}</pre>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import productoService from '@/services/productoService'

const products = ref([])

const loadProducts = async () => {
  try {
    const response = await productoService.getAll()
    products.value = response.data
  } catch (error) {
    console.error(error)
  }
}

const crearProducto = async () => {
  const producto = {
    nombre: "iPhone 17 Pro",
    descripcion: "Producto creado desde Vue",
    sku: `IPH-${Date.now()}`,
    precio: 5899.99,
    cantidad: 20
  }

  try {
    await productoService.create(producto)

    alert("Producto creado correctamente")

    await loadProducts()

  } catch (error) {
    console.error(error)
    alert("Error creando producto")
  }
}

onMounted(() => {
  loadProducts()
})
</script>

<style scoped>

button{
    padding:10px 20px;
    cursor:pointer;
    margin-right:10px;
}

</style>