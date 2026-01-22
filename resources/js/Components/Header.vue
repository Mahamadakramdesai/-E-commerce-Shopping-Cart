<script setup>
import { ref, computed, provide } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import axios from 'axios';
const showCart = ref(false)
const user = computed(() => usePage().props.auth.user)
const cart = computed(() => usePage().props.cart)

const updateQty = (itemId, type) => {
  router.post('/cart/update', {
    item_id: itemId,
    type: type
  }, {
    headers: {
      Accept: 'application/json'
    }
  }, {
    preserveScroll: true,
  })
}

const logout = () => {
  router.post('/logout');
};

const removeItem = async (cartItemId) => {
  try {
    router.delete(`/cart/item/${cartItemId}`, {
      preserveScroll: true,
    });

    // Update UI instantly
    cart.items = cart.items.filter(item => item.id !== cartItemId);

  } catch (error) {
    console.error('Failed to remove item', error);
  }
};

// PLACE ORDER ✅
const placeOrder = () => {
  if (!confirm('Are you sure you want to place this order?')) return

  router.post(
    '/place-order',
    {},
    {
      preserveScroll: true,
      preserveState: true,
      onSuccess: (page) => {
        // Show success message
        //alert('Order placed successfully')

        // Empty cart locally without refresh
        cart.value.items = []

        // Close cart slide panel
        showCart.value = false
      },
      onError: (errors) => {
        alert(errors?.error || 'Order failed')
      }
    }
  )
}

const cartTotal = computed(() => {
  return cart.value?.items?.reduce(
    (total, item) => total + item.quantity * item.product.price,
    0
  ) || 0
})

const successMsg = ref('')

onSuccess: () => {
  successMsg.value = 'Order placed successfully'
  cart.value.items = []
  showCart.value = false

  setTimeout(() => (successMsg.value = ''), 3000)
}
provide('cart', cart);
</script>

<template>
  <header class="bg-blue-600 text-white px-6 py-3 flex items-center gap-6">
    <!-- LOGO -->
    <h1 class="text-xl font-bold">MyShop</h1>

    <!-- USER -->
    <span v-if="user">{{ user.name }}</span>

    <!-- CART -->
    <button class="relative" @click="showCart = true">
      🛒 Cart
      <span v-if="cart?.items?.length" class="absolute -top-2 -right-2 bg-red-500 text-xs px-2 rounded-full">
        {{ cart.items.length }}
      </span>
    </button>
    <div class="actions flex items-center space-x-4">

      <button @click="logout" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
        Logout
      </button>
    </div>
  </header>

  <!-- CART SLIDE PANEL -->
  <div v-if="showCart" class="fixed inset-0 bg-black/40 z-50">
    <div class="absolute right-0 top-0 w-96 h-full bg-white p-4">
      <h2 class="text-lg font-bold mb-4">My Cart</h2>

      <div v-for="item in cart.items" :key="item.id" class="flex justify-between items-center mb-4 border-b pb-3">
        <!-- PRODUCT INFO -->
        <div>
          <p class="font-medium">{{ item.product.name }}</p>
          <p class="text-sm text-gray-500">
            ₹{{ item.product.price }} × {{ item.quantity }}
          </p>
        </div>

        <!-- QTY -->
        <div class="flex items-center gap-2">
          <button class="px-2 border" @click="updateQty(item.id, 'decrease')">
            −
          </button>

          <span>{{ item.quantity }}</span>

          <button class="px-2 border rounded
         disabled:opacity-50
         disabled:cursor-not-allowed
         disabled:bg-gray-200" @click="updateQty(item.id, 'increase')"
            :disabled="item.product.stock_quantity <= item.quantity">
            +
          </button>

        </div>

        <!-- ITEM TOTAL + REMOVE -->
        <div class="text-right">
          <p class="font-semibold">
            ₹{{ item.product.price * item.quantity }}
          </p>
          <button class="text-red-600 font-bold text-sm" @click="removeItem(item.id)">
            ✕
          </button>
        </div>
      </div>
      <!-- CART TOTAL -->
      <div v-if="cart?.items?.length" class="border-t pt-4 mb-4">
        <div class="flex justify-between text-lg font-semibold">
          <span>Total</span>
          <span>₹{{ cartTotal }}</span>
        </div>
      </div>

      <div class="mt-6 space-y-2">
        <button v-if="cart?.items?.length" class="w-full bg-green-600 text-white py-2" @click="placeOrder">
          Place Order
        </button>

        <button class="w-full bg-blue-600 text-white py-2" @click="showCart = false">
          Close
        </button>

        <div v-if="successMsg" class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded">
          {{ successMsg }}
        </div>
      </div>
    </div>


  </div>

</template>
