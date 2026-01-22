<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3'
defineProps({ cart: Object })
defineEmits(['close'])
defineOptions({ layout: AppLayout })
const inc = (item) =>
  router.patch(`/cart/update/${item.id}/${item.quantity + 1}`, {}, { preserveScroll: true })

const dec = (item) =>
  router.patch(`/cart/update/${item.id}/${item.quantity - 1}`, {}, { preserveScroll: true })

  

</script>

<template>
  <div class="fixed inset-0 bg-black/40 z-50" @click="$emit('close')">
    <div class="absolute right-0 top-0 h-full w-96 bg-white p-4" @click.stop>
      <h2 class="text-xl font-bold mb-4">My Cart</h2>

      <div v-if="!cart || cart.items.length === 0">
        Cart is empty
      </div>

      <div
        v-for="item in cart.items"
        :key="item.id"
        class="flex justify-between items-center mb-3"
      >
        <span>{{ item.product.name }}</span>

        <div class="flex gap-2">
          <button @click="dec(item)">−</button>
          <span>{{ item.quantity }}</span>
          <button @click="inc(item)">+</button>
        </div>
      </div>

      <button class="mt-4 w-full bg-blue-600 text-white py-2"
        @click="$emit('close')">
        Close
      </button>
    </div>
  </div>
</template>
