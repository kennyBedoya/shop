<template>

    <div>

        <h1>Productos</h1>

        <button @click="loadProducts">

            Actualizar

        </button>

        <pre>

{{ products }}

        </pre>

    </div>

</template>

<script setup>

import { ref, onMounted } from "vue";

import productoService from "@/services/productoService";

const products = ref([]);

const loadProducts = async () => {

    try {

        const response = await productoService.getAll();

        products.value = response.data;

    } catch (error) {

        console.error(error);

    }

};

onMounted(() => {

    loadProducts();

});

</script>