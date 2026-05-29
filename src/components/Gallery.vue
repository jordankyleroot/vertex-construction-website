<template>
  <div>
    <div v-if="displayedImages.length > 0" :class="gridClass">
      <div
        v-for="(image, index) in displayedImages"
        :key="index"
        class="group relative overflow-hidden cursor-pointer bg-slate-100"
        :class="index === 0 && columns === 3 ? 'md:col-span-2 md:row-span-2' : ''"
        @click="openLightbox(index)"
      >
        <img
          :src="image.url"
          :alt="image.alt"
          class="w-full h-full object-cover aspect-square group-hover:scale-105 transition-transform duration-500"
          loading="lazy"
        />
        <!-- Hover overlay -->
        <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/50 transition-colors duration-300 flex items-center justify-center">
          <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <div class="w-12 h-12 rounded-full bg-brand flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-else class="text-center text-slate-500 py-12">No images available</div>

    <!-- Lightbox -->
    <Teleport to="body">
      <div
        v-if="lightboxOpen"
        class="fixed inset-0 z-[100] bg-black/95 flex items-center justify-center p-4"
        @click="closeLightbox"
      >
        <button @click.stop="closeLightbox" class="absolute top-5 right-5 w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
        <button v-if="lightboxIndex > 0" @click.stop="lightboxIndex--" class="absolute left-4 w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </button>
        <button v-if="lightboxIndex < displayedImages.length - 1" @click.stop="lightboxIndex++" class="absolute right-4 w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </button>
        <img
          :src="displayedImages[lightboxIndex]?.url"
          :alt="displayedImages[lightboxIndex]?.alt"
          class="max-w-full max-h-[90vh] object-contain shadow-2xl"
          @click.stop
        />
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 text-xs text-white/40 font-medium">
          {{ lightboxIndex + 1 }} / {{ displayedImages.length }}
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  limit: { type: Number, default: null },
  columns: { type: Number, default: 3 },
  exclude: { type: Array, default: () => ['logo.jpeg'] },
})

const modules = import.meta.glob('../assets/images/*.jpeg', { eager: true })

const images = computed(() => {
  return Object.entries(modules)
    .filter(([path]) => !props.exclude.includes(path.split('/').pop()))
    .map(([path, mod]) => ({
      url: mod.default || mod,
      alt: path.split('/').pop().replace(/\.[^.]+$/, ''),
    }))
})

const displayedImages = computed(() =>
  props.limit ? images.value.slice(0, props.limit) : images.value
)

const gridClass = computed(() => ({
  2: 'grid grid-cols-1 md:grid-cols-2 gap-3',
  3: 'grid grid-cols-2 md:grid-cols-3 gap-3',
  4: 'grid grid-cols-2 md:grid-cols-4 gap-3',
}[props.columns] || 'grid grid-cols-2 md:grid-cols-3 gap-3'))

const lightboxOpen = ref(false)
const lightboxIndex = ref(0)

function openLightbox(i) {
  lightboxIndex.value = i
  lightboxOpen.value = true
  document.body.style.overflow = 'hidden'
}

function closeLightbox() {
  lightboxOpen.value = false
  document.body.style.overflow = ''
}
</script>
