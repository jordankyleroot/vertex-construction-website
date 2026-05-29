<template>
  <div class="min-h-screen flex flex-col">
    <Navbar />
    <main class="flex-1">
      <!-- Navbar is fixed/transparent so pages handle their own top spacing -->
      <RouterView />
    </main>
    <Footer />
  </div>
  
</template>

<script setup>
import { RouterView } from 'vue-router'
import Navbar from './components/Navbar.vue'
import Footer from './components/Footer.vue'
</script>