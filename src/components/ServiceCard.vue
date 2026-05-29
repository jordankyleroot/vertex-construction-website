<template>
  <div class="group relative bg-white border border-slate-100 hover:border-brand hover:shadow-xl hover:shadow-brand/10 transition-all duration-300 p-8 overflow-hidden">
    <!-- Animated accent line top -->
    <div class="absolute top-0 left-0 w-0 h-0.5 bg-brand group-hover:w-full transition-all duration-500"></div>

    <!-- Number watermark -->
    <span class="absolute top-4 right-5 text-6xl font-black text-slate-50 group-hover:text-brand/10 transition-colors select-none leading-none">
      {{ String(index).padStart(2, '0') }}
    </span>

    <!-- Icon box -->
    <div class="relative w-14 h-14 flex items-center justify-center bg-slate-900 text-brand mb-6 group-hover:bg-brand group-hover:text-slate-900 transition-colors duration-300 flex-shrink-0">
      <!-- SVG icon rendered from iconPath prop -->
      <svg
        v-if="iconPath"
        xmlns="http://www.w3.org/2000/svg"
        class="w-6 h-6"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
        stroke-width="1.75"
      >
        <path
          v-for="(d, i) in iconPaths"
          :key="i"
          stroke-linecap="round"
          stroke-linejoin="round"
          :d="d"
        />
      </svg>
      <!-- Fallback slot -->
      <slot v-else name="icon">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 13h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2h-3l-2-2H10L8 5H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
      </slot>
    </div>

    <h3 class="text-slate-900 text-lg font-bold mb-2 relative z-10">{{ title }}</h3>
    <p class="text-slate-500 text-sm leading-relaxed relative z-10">{{ description }}</p>

    <div class="mt-6 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand opacity-0 group-hover:opacity-100 transition-opacity duration-300">
      Learn More
      <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
      </svg>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  title: { type: String, required: true },
  description: { type: String, required: true },
  index: { type: Number, default: 1 },
  // Pass one or more SVG <path d="..."> strings separated by '|'
  iconPath: { type: String, default: '' },
})

// Support multi-path icons split by |
const iconPaths = computed(() => props.iconPath ? props.iconPath.split('|') : [])
</script>
