<template>
  <div class="group relative overflow-hidden bg-white shadow-md hover:shadow-2xl hover:shadow-slate-900/20 transition-all duration-400">
    <!-- Image -->
    <div class="relative aspect-[4/3] overflow-hidden">
      <img
        :src="image"
        :alt="title"
        class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500"
      />
      <!-- Overlay on hover -->
      <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/40 transition-colors duration-300"></div>

      <!-- Tags overlay -->
      <div class="absolute top-3 left-3 flex flex-wrap gap-1">
        <span
          v-for="tag in tags.slice(0,2)" :key="tag"
          class="px-2 py-0.5 text-xs font-semibold bg-brand text-slate-900 uppercase tracking-wide"
        >{{ tag }}</span>
      </div>
    </div>

    <!-- Content -->
    <div class="p-5 border-t-2 border-transparent group-hover:border-brand transition-colors duration-300">
      <h3 class="text-slate-900 font-bold text-base leading-snug mb-1">{{ title }}</h3>
      <div class="flex items-center gap-1.5 text-sm text-slate-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-brand flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        {{ location }}
      </div>
      <div v-if="price" class="mt-2 text-brand font-bold text-base">{{ price }}</div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  image: { type: String, required: true },
  title: { type: String, required: true },
  location: { type: String, required: true },
  price: { type: String, default: '' },
  tags: { type: Array, default: () => [] },
})
</script>
