<template>
  <section class="relative py-24 bg-slate-900 overflow-hidden">
    <!-- Background texture lines -->
    <div class="absolute inset-0 opacity-5">
      <div class="absolute inset-0" style="background-image: repeating-linear-gradient(0deg, transparent, transparent 40px, #fff 40px, #fff 41px), repeating-linear-gradient(90deg, transparent, transparent 40px, #fff 40px, #fff 41px);"></div>
    </div>

    <!-- Gold accent bar -->
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-brand via-brand-light to-brand-dark"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <p class="section-label mb-4 justify-center">Our Track Record</p>
        <h2 class="text-white">Numbers That Speak for Themselves</h2>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-px bg-slate-800">
        <div
          v-for="(stat, i) in stats" :key="stat.label"
          class="bg-slate-900 px-8 py-10 text-center hover:bg-slate-800 transition-colors group"
        >
          <div class="text-5xl md:text-6xl font-black text-brand mb-2 group-hover:scale-110 transition-transform duration-200 inline-block">
            {{ stat.value }}
          </div>
          <div class="text-xs font-semibold uppercase tracking-widest text-slate-400">{{ stat.label }}</div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const stats = [
  { label: 'Projects Completed', value: '120+' },
  { label: 'Acres Developed',    value: '450+' },
  { label: 'Happy Clients',      value: '300+' },
  { label: 'Years Experience',   value: '15+' },
]
</script>
