<template>
  <div>
    <!-- Hero -->
    <section class="relative pt-40 pb-0 overflow-hidden min-h-[60vh] flex items-end">
      <div class="absolute inset-0">
        <img :src="heroImg" alt="Construction services" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-slate-900/20"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 to-transparent"></div>
      </div>
      <div class="absolute top-0 right-0 w-2/5 h-1 bg-brand"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 w-full">
        <p class="section-label mb-4">What We Offer</p>
        <h1 class="text-white mb-4">Our Services</h1>
        <p class="text-slate-300 text-lg max-w-xl">Comprehensive construction and property development solutions delivered with precision.</p>
      </div>
    </section>

    <!-- Core 3 services with images -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-px bg-slate-100">
          <div v-for="(svc, i) in coreServices" :key="svc.title" class="bg-white overflow-hidden group hover:shadow-2xl transition-shadow">
            <div class="relative h-56 overflow-hidden">
              <img :src="svc.image" :alt="svc.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
              <div class="absolute inset-0 bg-slate-900/50 group-hover:bg-slate-900/30 transition-colors"></div>
              <div class="absolute top-4 left-4 w-10 h-10 bg-brand flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                  <path v-for="(d, pi) in svc.iconPath.split('|')" :key="pi" stroke-linecap="round" stroke-linejoin="round" :d="d" />
                </svg>
              </div>
            </div>
            <div class="p-8 relative overflow-hidden">
              <div class="absolute top-4 right-5 text-6xl font-black text-slate-50 select-none leading-none group-hover:text-brand/10 transition-colors">{{ String(i+1).padStart(2,'0') }}</div>
              <h3 class="text-slate-900 font-bold text-lg mb-3 relative z-10">{{ svc.title }}</h3>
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
      </div>
    </section>

    <!-- Additional services grid -->
    <section class="py-24 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl mb-14">
          <p class="section-label mb-4">More Services</p>
          <h2 class="text-slate-900">Specialised Expertise</h2>
          <p class="mt-3">Beyond core construction — a full suite of specialist services.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
          <div v-for="svc in extraServices" :key="svc.title" class="bg-white border border-slate-100 p-6 hover:border-brand hover:shadow-lg transition group">
            <div class="w-10 h-10 flex items-center justify-center bg-slate-900 text-brand mb-4 group-hover:bg-brand group-hover:text-slate-900 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path v-for="(d, pi) in svc.iconPath.split('|')" :key="pi" stroke-linecap="round" stroke-linejoin="round" :d="d" />
              </svg>
            </div>
            <h3 class="font-bold text-slate-900 text-base mb-2">{{ svc.title }}</h3>
            <p class="text-sm text-slate-500">{{ svc.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Land Survey section with image -->
    <section class="py-0 overflow-hidden">
      <div class="grid lg:grid-cols-2 min-h-[500px]">
        <div class="relative overflow-hidden min-h-[300px]">
          <img :src="surveyImg" alt="Land survey" class="w-full h-full object-cover" />
        </div>
        <div class="bg-slate-900 px-8 lg:px-16 py-16 flex flex-col justify-center">
          <p class="section-label mb-4">Land Services</p>
          <h2 class="text-white mb-6">Land Survey &amp; Development</h2>
          <p class="text-slate-400 text-sm mb-8">Essential services for construction, real estate transactions, land development, and legal compliance.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div v-for="item in surveyItems" :key="item" class="flex items-center gap-3">
              <span class="w-5 h-5 rounded-full bg-brand flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-slate-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
              </span>
              <span class="text-slate-300 text-sm">{{ item }}</span>
            </div>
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
          <h2 class="text-white">Why Choose Vertex Construction</h2>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-px bg-slate-800">
          <div v-for="point in whyUs" :key="point.title" class="bg-slate-900 p-8 hover:bg-slate-800 transition group">
            <div class="text-3xl font-black text-brand mb-4 group-hover:scale-110 transition-transform inline-block">{{ point.icon }}</div>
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

import heroImg    from '../assets/images/construction 6.jpeg'
import surveyImg  from '../assets/images/land survey.jpeg'
import img1       from '../assets/images/completed residetial.jpeg'
import img2       from '../assets/images/land development.jpeg'
import img3       from '../assets/images/interior.jpeg'

const coreServices = [
  {
    title: 'Construction',
    description: 'Residential, commercial, and renovation projects delivered with precision and excellence.',
    items: ['Residential construction', 'Commercial buildings', 'Renovations & remodels', 'Custom home building'],
    iconPath: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
    image: img1,
  },
  {
    title: 'Land Development',
    description: 'Curated plots, site acquisition, infrastructure development, and property sales.',
    items: ['Land acquisition', 'Site planning', 'Infrastructure development', 'Property sales'],
    iconPath: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z|M15 11a3 3 0 11-6 0 3 3 0 016 0z',
    image: img2,
  },
  {
    title: 'Interior Design',
    description: 'Elegant interiors, professional painting, flooring, and compound design.',
    items: ['Interior finishing', 'Floor installation', 'Painting & décor', 'Compound designing'],
    iconPath: 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
    image: img3,
  },
]

const extraServices = [
  { title: 'Project Management',          description: 'End-to-end planning, budgeting, and on-site supervision.',          iconPath: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4' },
  { title: 'Metal Fabrication',            description: 'Gates, roofing frames, staircases, and decorative metalwork.',        iconPath: 'M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z' },
  { title: 'Plumbing',                     description: 'Full plumbing installations and repairs for all property types.',      iconPath: 'M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z' },
  { title: 'Savings Program',              description: 'Structured savings plans to help you achieve homeownership.',          iconPath: 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z' },
]

const surveyItems = [
  'Land surveying', 'Engineering surveys', 'Land title processing', 'Topographic mapping',
  'Boundary opening', 'Land Subdivision', 'Land & Property valuation', 'GIS & Remote sensing',
  'Building plans & Architectural designs', 'General construction merchandise',
]

const whyUs = [
  { icon: '🏆', title: 'Expert Team',        body: 'Experienced professionals with deep expertise in construction and property development.' },
  { icon: '🧱', title: 'Quality Materials',  body: 'We source only the finest materials from trusted suppliers for lasting results.' },
  { icon: '⏰', title: 'Timely Delivery',    body: 'We work diligently to complete every project on time without compromising quality.' },
  { icon: '💰', title: 'Clear Pricing',       body: 'Transparent, upfront pricing — no hidden costs or surprises at any stage.' },
]
</script>
