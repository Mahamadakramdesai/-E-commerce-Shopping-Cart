<script setup>
import { router } from '@inertiajs/vue3'

defineProps({ cart: Object })

const updateQty = (item, qty) => {
  if (qty < 1) return
  router.patch(`/cart/item/${item.id}`, { quantity: qty })
}

const removeItem = (id) => {
  router.delete(`/cart/item/${id}`)
}
</script>

<template>
  <div>
    <h1 class="text-2xl font-bold mb-6">My Cart</h1>

    <div
      v-for="item in cart.items"
      :key="item.id"
      class="flex items-center gap-4 border-b py-3"
    >
      <span class="w-40">{{ item.product.name }}</span>

      <button @click="updateQty(item, item.quantity - 1)">-</button>
      <span>{{ item.quantity }}</span>
      <button @click="updateQty(item, item.quantity + 1)" >+</button>

      <button
        class="text-red-600 ml-auto"
        @click="removeItem(item.id)"
      >
        Remove
      </button>
    </div>
  </div>
</template>
