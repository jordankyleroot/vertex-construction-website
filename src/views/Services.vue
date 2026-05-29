<template>
  <div>
    <!-- Page hero -->
    <section class="relative pt-40 pb-24 bg-slate-900 overflow-hidden">
      <div class="absolute inset-0 opacity-20">
        <img src="../assets/images/construction 6.jpeg" alt="" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-slate-900/70"></div>
      </div>
      <div class="absolute top-0 right-0 w-1/3 h-1 bg-brand"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="section-label mb-4">What We Offer</p>
        <h1 class="text-white mb-4">Our Services</h1>
        <p class="text-slate-300 text-lg max-w-xl">Comprehensive construction and property development solutions delivered with precision and pride.</p>
      </div>
    </section>

    <!-- Core services -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-px bg-slate-100">
          <div v-for="(svc, i) in coreServices" :key="svc.title" class="bg-white p-10 hover:shadow-xl hover:z-10 relative transition-shadow group overflow-hidden">
            <div class="absolute top-0 left-0 w-0 h-0.5 bg-brand group-hover:w-full transition-all duration-500"></div>
            <!-- Number watermark -->
            <span class="absolute top-4 right-5 text-6xl font-black text-slate-50 group-hover:text-brand/10 transition-colors select-none leading-none">
              {{ String(i + 1).padStart(2, '0') }}
            </span>
            <div class="w-14 h-14 flex items-center justify-center bg-slate-900 text-brand mb-6 group-hover:bg-brand group-hover:text-slate-900 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path v-for="(d, pi) in svc.iconPath.split('|')" :key="pi" stroke-linecap="round" stroke-linejoin="round" :d="d" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3 relative z-10">{{ svc.title }}</h3>
            <p class="text-slate-500 text-sm mb-5 relative z-10">{{ svc.description }}</p>
            <ul class="space-y-2 relative z-10">
              <li v-for="item in svc.items" :key="item" class="flex items-center gap-2 text-sm text-slate-600">
                <span class="w-1.5 h-1.5 rounded-full bg-brand flex-shrink-0"></span>
                {{ item }}
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Survey services -->
    <section class="py-24 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl mb-14">
          <p class="section-label mb-4">Land Services</p>
          <h2 class="text-slate-900 mb-4">Land Survey &amp; Development</h2>
          <p>Essential services for construction, real estate transactions, land development, and legal purposes.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
          <div v-for="s in surveyTypes" :key="s.title" class="bg-white border border-slate-100 p-6 hover:border-brand hover:shadow-lg transition group">
            <div class="w-10 h-10 flex items-center justify-center bg-brand/10 text-brand mb-4 group-hover:bg-brand group-hover:text-slate-900 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
              </svg>
            </div>
            <h3 class="font-bold text-slate-900 text-base mb-2">{{ s.title }}</h3>
            <p class="text-sm text-slate-500">{{ s.description }}</p>
          </div>
        </div>

        <div class="bg-slate-900 p-10 grid md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="item in surveyItems" :key="item" class="flex items-center gap-3 text-sm text-slate-300">
            <span class="w-5 h-5 rounded-full bg-brand flex items-center justify-center flex-shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-slate-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
              </svg>
            </span>
            {{ item }}
          </div>
        </div>
      </div>
    </section>

    <!-- Gallery -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
          <p class="section-label mb-4 justify-center">Our Work</p>
          <h2 class="text-slate-900">Services in Action</h2>
        </div>
        <Gallery :limit="9" :columns="3" />
      </div>
    </section>

    <!-- Why us -->
    <section class="py-24 bg-slate-900">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
          <p class="section-label mb-4 justify-center">Our Edge</p>
          <h2 class="text-white">Why Choose BS Build &amp; Save</h2>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-px bg-slate-800">
          <div v-for="point in whyUs" :key="point.title" class="bg-slate-900 p-8 hover:bg-slate-800 transition group">
            <div class="text-4xl font-black text-brand mb-4 group-hover:scale-110 transition-transform inline-block">{{ point.icon }}</div>
            <h3 class="text-white font-bold mb-2">{{ point.title }}</h3>
            <p class="text-slate-400 text-sm">{{ point.body }}</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import Gallery from '../components/Gallery.vue'

const coreServices = [
  {
    title: 'Construction',
    description: 'Residential, commercial, and renovation projects delivered with precision and excellence.',
    items: ['Residential construction', 'Commercial buildings', 'Renovations & remodels', 'Custom home building'],
    iconPath: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
  },
  {
    title: 'Land Development',
    description: 'Curated plots, site acquisition, infrastructure development, and property sales.',
    items: ['Land acquisition', 'Site planning', 'Infrastructure development', 'Property sales'],
    iconPath: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z|M15 11a3 3 0 11-6 0 3 3 0 016 0z',
  },
  {
    title: 'Project Management',
    description: 'End-to-end planning, budgeting, and on-site supervision for seamless delivery.',
    items: ['Project planning', 'Budget management', 'On-site supervision', 'Quality assurance'],
    iconPath: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
  },
]

const surveyTypes = [
  { title: 'Boundary Survey', description: 'Accurate property boundary identification and marking.' },
  { title: 'Subdivision Survey', description: 'Dividing land into smaller parcels for development.' },
  { title: 'Topographic Survey', description: 'Detailed mapping of terrain and elevation features.' },
  { title: 'Construction Survey', description: 'Site layout and elevation control for construction.' },
]

const surveyItems = [
  'Land surveying', 'Engineering surveys', 'Land title processing & registration',
  'Topographic mapping', 'Boundary opening (with or without reports)', 'Land Subdivision',
  'Land & Property valuation', 'Physical planning, GIS & Remote sensing',
  'Building plans & Architectural designs', 'General construction merchandise', 'Other real estate related business',
]

const whyUs = [
  { icon: '🏆', title: 'Expert Team', body: 'Experienced professionals with deep expertise in construction and property development.' },
  { icon: '🧱', title: 'Quality Materials', body: 'We source only the finest materials from trusted suppliers for lasting results.' },
  { icon: '⏰', title: 'Timely Delivery', body: 'We work diligently to complete projects on time without compromising quality.' },
  { icon: '💰', title: 'Transparent Pricing', body: 'Clear, upfront pricing — no hidden costs or surprises throughout the project.' },
]
</script>
