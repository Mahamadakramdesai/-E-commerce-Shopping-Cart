<script setup>
import { ref, computed } from 'vue'
import { usePage, router } from '@inertiajs/vue3'
import CartDrawer from '@/Components/CartDrawer.vue'

const page = usePage()
const cart = computed(() => page.props.cart)

const showCart = ref(false)

const cartCount = computed(() =>
  cart.value?.items?.reduce((t, i) => t + i.quantity, 0) || 0
)
</script>

<template>
  <header class="flex justify-between items-center p-4 border-b">
    <h1 class="font-bold">My Shop</h1>

    <button @click="showCart = true" class="relative">
      🛒
      <span
        v-if="cartCount"
        class="absolute -top-2 -right-2 bg-red-600 text-white text-xs px-2 rounded-full"
      >
        {{ cartCount }}
      </span>
    </button>
  </header>

  <CartDrawer
    v-if="showCart"
    :cart="cart"
    @close="showCart = false"
  />

  <main class="p-6">
    <slot />
  </main>
</template>
