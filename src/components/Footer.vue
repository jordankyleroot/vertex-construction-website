<template>
  <footer class="bg-slate-950 text-white">
    <div class="h-1 bg-gradient-to-r from-brand via-brand-light to-brand-dark"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">

        <!-- Brand -->
        <div class="lg:col-span-2">
          <div class="flex items-center gap-3 mb-5">
            <div class="relative">
              <div class="h-12 w-12 bg-brand flex items-center justify-center font-black text-slate-900 text-lg rounded">
                VC
              </div>
              <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-white rounded-full border-2 border-brand"></span>
            </div>
            <div>
              <h3 class="text-lg font-black tracking-wide">Vertex Construction</h3>
              <p class="text-brand text-xs font-semibold uppercase tracking-widest">Ltd.</p>
            </div>
          </div>
          <p class="text-slate-400 text-sm leading-relaxed max-w-sm mb-6">
            A premier construction and land development company established in 2018. We are dedicated to delivering high-quality work while creating employment and building sustainable communities.
          </p>
          <div class="flex items-center gap-3">
            <a href="tel:+2560700123456" class="w-9 h-9 flex items-center justify-center bg-slate-800 hover:bg-brand hover:text-slate-900 text-slate-400 transition-colors rounded">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
            </a>
            <a href="mailto:info@vertexconstruction.co.ug" class="w-9 h-9 flex items-center justify-center bg-slate-800 hover:bg-brand hover:text-slate-900 text-slate-400 transition-colors rounded">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div>
          <h4 class="text-white text-sm font-bold uppercase tracking-widest mb-5">Quick Links</h4>
          <ul class="space-y-3">
            <li v-for="link in navLinks" :key="link.to">
              <RouterLink :to="link.to" class="flex items-center gap-2 text-sm text-slate-400 hover:text-brand transition-colors group">
                <span class="w-4 h-px bg-slate-700 group-hover:bg-brand group-hover:w-6 transition-all"></span>
                {{ link.label }}
              </RouterLink>
            </li>
          </ul>
        </div>

        <!-- Contact -->
        <div>
          <h4 class="text-white text-sm font-bold uppercase tracking-widest mb-5">Contact Us</h4>
          <ul class="space-y-4">
            <li class="flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
              <div class="text-sm text-slate-400">
                <a href="tel:+2560700123456" class="hover:text-brand transition-colors block">0700 123 456</a>
                <a href="tel:+2560712345678" class="hover:text-brand transition-colors block">0712 345 678</a>
              </div>
            </li>
            <li class="flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              <a href="mailto:info@vertexconstruction.co.ug" class="text-sm text-slate-400 hover:text-brand transition-colors">
                info@vertexconstruction.co.ug
              </a>
            </li>
            <li class="flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <div class="text-sm text-slate-400">
                Plot 23, Construction Avenue<br />Kampala, Uganda
              </div>
            </li>
          </ul>
        </div>
      </div>

      <!-- Services row -->
      <div class="py-8 border-b border-slate-800">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-500 mb-4">Our Services</p>
        <div class="flex flex-wrap gap-x-6 gap-y-2">
          <span v-for="s in services" :key="s" class="text-xs text-slate-500 hover:text-brand transition-colors cursor-default">{{ s }}</span>
        </div>
      </div>

      <!-- Copyright -->
      <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-slate-600">
        <p>&copy; {{ currentYear }} Vertex Construction Ltd. All rights reserved.</p>
        <p>Established 2018 · Kampala, Uganda</p>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'

const currentYear = computed(() => new Date().getFullYear())

const navLinks = [
  { to: '/',           label: 'Home' },
  { to: '/about',      label: 'About Us' },
  { to: '/services',   label: 'Services' },
  { to: '/properties', label: 'Projects & Land' },
  { to: '/contact',    label: 'Contact' },
]

const services = [
  'Construction', 'Land Development', 'Project Management', 'Land Surveying',
  'Interior Design', 'Property Management', 'Painting', 'Metal Fabrication',
  'Welding', 'Plumbing', 'Compound Designing', 'Land Sales',
]
</script>
