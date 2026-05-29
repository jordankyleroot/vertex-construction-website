<template>
  <section class="relative min-h-screen flex items-end overflow-hidden">
    <!-- Background image with parallax feel -->
    <div class="absolute inset-0 -z-10">
      <img :src="bgUrl" alt="Vertex Construction" class="h-full w-full object-cover scale-105" loading="eager" />
      <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/65 to-slate-900/25"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-transparent to-transparent"></div>
    </div>

    <!-- Gold accent top-right -->
    <div class="absolute top-0 right-0 w-2/5 h-1 bg-brand"></div>
    <!-- Subtle diagonal stripe -->
    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-white to-transparent"></div>

    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-32 pt-44 md:pb-40 md:pt-52">
      <div class="max-w-3xl">
        <div class="flex items-center gap-3 mb-6">
          <span class="h-px w-8 bg-brand"></span>
          <span class="text-brand text-xs font-bold uppercase tracking-widest">East Africa's Premier Builder</span>
        </div>

        <h1 class="text-white font-black leading-[1.04] mb-6 drop-shadow-xl">
          Building<br />
          <span class="text-brand">Excellence.</span><br />
          Developing<br />Futures.
        </h1>

        <p class="text-slate-300 text-lg md:text-xl max-w-xl mb-10 leading-relaxed">
          Vertex Construction Ltd. delivers premium residential, commercial, and land development projects — built to last, delivered on time.
        </p>

        <div class="flex flex-wrap gap-4">
          <RouterLink to="/properties" class="btn-primary">
            Explore Our Projects
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </RouterLink>
          <RouterLink to="/contact" class="btn-outline">
            Get a Free Quote
          </RouterLink>
        </div>
      </div>

      <!-- Stats bar -->
      <div class="mt-16 inline-grid grid-cols-2 md:grid-cols-4 gap-px bg-brand/20 overflow-hidden">
        <div v-for="stat in stats" :key="stat.label" class="bg-slate-900/80 backdrop-blur-sm px-7 py-5">
          <div class="text-3xl font-black text-brand">{{ stat.value }}</div>
          <div class="text-xs text-slate-400 font-semibold mt-0.5 uppercase tracking-wider">{{ stat.label }}</div>
        </div>
      </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-40 md:bottom-48 right-8 flex flex-col items-center gap-1 text-white/30 rotate-90 origin-right hidden md:flex">
      <span class="text-xs tracking-widest uppercase">Scroll</span>
      <div class="w-8 h-px bg-white/30"></div>
    </div>
  </section>
</template>

<script setup>
import { RouterLink } from 'vue-router'
import heroBg from '../assets/images/landing.jpeg'

const bgUrl = heroBg

const stats = [
  { value: '120+', label: 'Projects Done' },
  { value: '450+', label: 'Acres Developed' },
  { value: '300+', label: 'Happy Clients' },
  { value: '15+',  label: 'Yrs Experience' },
]
</script>
