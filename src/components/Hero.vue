<template>
  <section class="relative min-h-screen flex items-end overflow-hidden">
    <!-- Background image -->
    <div class="absolute inset-0 -z-10">
      <img :src="bgUrl" alt="BS Build & Save Construction Company" class="h-full w-full object-cover" loading="eager" />
      <!-- Multi-layer gradient for dramatic effect -->
      <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-slate-900/20"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-slate-900/80 via-transparent to-transparent"></div>
    </div>

    <!-- Decorative angled accent bar -->
    <div class="absolute top-0 right-0 w-1/3 h-2 bg-brand"></div>

    <!-- Content -->
    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24 pt-40 md:pb-32 md:pt-48">
      <div class="max-w-3xl">
        <p class="section-label mb-6 text-brand">Uganda's Trusted Builder</p>

        <h1 class="text-white font-black leading-[1.05] mb-6">
          Building with<br />
          <span class="text-brand">Integrity.</span><br />
          Developing Land<br />
          with Vision.
        </h1>

        <p class="text-slate-300 text-lg md:text-xl max-w-xl mb-10 leading-relaxed">
          BS Build &amp; Save delivers quality construction and curated land opportunities for homes and investments across Uganda.
        </p>

        <div class="flex flex-wrap gap-4">
          <RouterLink to="/properties" class="btn-primary">
            View Our Projects
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </RouterLink>
          <RouterLink to="/contact" class="btn-outline">
            Get a Free Quote
          </RouterLink>
        </div>
      </div>

      <!-- Floating stats bar -->
      <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-px bg-white/10 rounded-none overflow-hidden max-w-3xl">
        <div v-for="stat in stats" :key="stat.label" class="bg-slate-900/70 backdrop-blur-sm px-6 py-5">
          <div class="text-2xl font-black text-brand">{{ stat.value }}</div>
          <div class="text-xs text-slate-400 font-medium mt-0.5 uppercase tracking-wider">{{ stat.label }}</div>
        </div>
      </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-1 text-white/40">
      <span class="text-xs tracking-widest uppercase">Scroll</span>
      <div class="w-px h-8 bg-gradient-to-b from-white/40 to-transparent animate-pulse"></div>
    </div>
  </section>
</template>

<script setup>
import { RouterLink } from 'vue-router'
import heroBg from '../assets/images/landing.jpeg'

const bgUrl = heroBg

const stats = [
  { value: '120+', label: 'Projects' },
  { value: '450+', label: 'Acres Developed' },
  { value: '300+', label: 'Clients' },
  { value: '15+', label: 'Yrs Experience' },
]
</script>
