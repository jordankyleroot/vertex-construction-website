<template>
  <header
    :class="[
      'fixed top-0 inset-x-0 z-50 transition-all duration-300',
      scrolled ? 'bg-slate-900 shadow-xl shadow-black/20' : 'bg-transparent'
    ]"
  >
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex h-20 items-center justify-between">

        <!-- Logo -->
        <RouterLink to="/" class="flex items-center gap-3 group">
          <div class="relative">
            <div class="h-11 w-11 bg-brand flex items-center justify-center font-black text-slate-900 text-lg rounded">
              VC
            </div>
            <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-white rounded-full border-2 border-brand"></span>
          </div>
          <div class="leading-tight">
            <div class="text-white font-black text-base tracking-wide">Vertex Construction</div>
            <div class="text-brand text-xs font-semibold tracking-widest uppercase">Ltd.</div>
          </div>
        </RouterLink>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-1">
          <RouterLink
            v-for="link in links" :key="link.to"
            :to="link.to"
            class="relative px-4 py-2 text-sm font-medium text-white/80 hover:text-white transition-colors group"
            active-class="!text-brand"
          >
            {{ link.label }}
            <span class="absolute bottom-0 left-4 right-4 h-px bg-brand scale-x-0 group-hover:scale-x-100 transition-transform duration-200 origin-left"></span>
          </RouterLink>
          <a
            href="tel:+2560700123456"
            class="ml-6 btn-primary text-xs"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            Call Us
          </a>
        </nav>

        <!-- Mobile Toggle -->
        <button @click="open = !open" class="md:hidden w-10 h-10 flex items-center justify-center text-white">
          <svg v-if="!open" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <Transition enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0" leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <div v-if="open" class="md:hidden bg-slate-900 border-t border-slate-800">
        <div class="px-4 py-4 space-y-1">
          <RouterLink
            v-for="link in links" :key="link.to"
            :to="link.to"
            @click="open = false"
            class="flex items-center gap-2 px-3 py-3 text-sm font-medium text-white/80 hover:text-white hover:bg-slate-800 rounded transition-colors"
            active-class="text-brand bg-slate-800"
          >
            {{ link.label }}
          </RouterLink>
          <a href="tel:+2560700123456" class="flex items-center gap-2 mt-3 btn-primary w-full justify-center text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            Call Us Now
          </a>
        </div>
      </div>
    </Transition>
  </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { RouterLink } from 'vue-router'

const open   = ref(false)
const scrolled = ref(false)

const links = [
  { to: '/',           label: 'Home' },
  { to: '/about',      label: 'About' },
  { to: '/services',   label: 'Services' },
  { to: '/properties', label: 'Projects & Land' },
  { to: '/contact',    label: 'Contact' },
]

function onScroll() { scrolled.value = window.scrollY > 40 }
onMounted(() => window.addEventListener('scroll', onScroll))
onUnmounted(() => window.removeEventListener('scroll', onScroll))
</script>
