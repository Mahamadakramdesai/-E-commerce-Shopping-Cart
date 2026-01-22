<script setup>
import Header from '@/Components/Header.vue'
</script>

<template>
  <div class="min-h-screen bg-gray-100">
    <!-- 🔥 FLIPKART HEADER -->
    <Header />

    <!-- PAGE CONTENT -->
    <main class="max-w-7xl mx-auto p-6">
      <slot />
    </main>
  </div>
</template>
