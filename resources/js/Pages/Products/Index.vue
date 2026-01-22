<script setup>
import { router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { inject, computed } from 'vue'

const cart = computed(() => usePage().props.cart)
defineProps({
  products: Array
})

const addToCart = (productId) => {
  router.post('/cart/add', {
    product_id: productId,
  }, {
    preserveScroll: true,
  })
}

</script>

<template>

  <AppLayout>
    <div class="grid grid-cols-4 gap-6">
     
      <div v-for="product in products" :key="product.id" class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold">{{ product.name }}</h3>
        <p>₹{{ product.price }}</p>

        <button class="mt-3 bg-blue-600 text-white px-4 py-2 rounded" @click="addToCart(product.id)"
          v-if="product.stock_quantity > 0">
          Add to Cart
        </button>
        <button class="mt-3 bg-red-600 text-white px-4 py-2 rounded" v-else>
          Out of stock
        </button>
      </div>
    </div> 
    <!-- {{ cart }} -->
  </AppLayout>
</template>
