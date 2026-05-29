<template>
  <div>
    <!-- Page hero -->
    <section class="relative pt-40 pb-24 bg-slate-900 overflow-hidden">
      <div class="absolute inset-0">
        <img :src="heroImage" alt="BS Build & Save Construction" class="w-full h-full object-cover opacity-20" />
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/90 to-slate-900/60"></div>
      </div>
      <div class="absolute top-0 right-0 w-1/3 h-1 bg-brand"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="section-label mb-4">Our Story</p>
        <h1 class="text-white mb-4">About BS Build &amp; Save</h1>
        <p class="text-slate-300 text-lg max-w-xl">Building dreams, one project at a time since 2021.</p>
      </div>
    </section>

    <!-- Company story -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-16 items-center">
          <div>
            <p class="section-label mb-4">Who We Are</p>
            <h2 class="text-slate-900 mb-6">Built from the Ground Up</h2>
            <p class="mb-4 text-base">
              Build &amp; Save Construction is a private limited company located in <strong>Ndejje Kanabba, Makindye Ssabagabo</strong> in <strong>Wakiso District</strong>. Established in <strong>2021</strong>, we have dedicated ourselves to delivering high-quality work in the construction industry while creating employment for youth across Uganda.
            </p>
            <p class="text-base">
              Our mission goes beyond construction — we empower communities by creating job opportunities and helping low-income earners achieve homeownership through our innovative savings mobilization program.
            </p>
          </div>

          <div class="bg-slate-900 p-8 relative">
            <div class="absolute top-0 left-0 w-1 h-full bg-brand"></div>
            <h3 class="text-brand text-sm font-bold uppercase tracking-widest mb-6">Company Details</h3>
            <ul class="space-y-5">
              <li v-for="detail in companyDetails" :key="detail.label" class="flex items-start gap-4">
                <div class="w-8 h-8 flex items-center justify-center bg-brand/10 text-brand flex-shrink-0 mt-0.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="detail.icon"/>
                  </svg>
                </div>
                <div>
                  <div class="text-xs font-bold uppercase tracking-widest text-slate-500 mb-0.5">{{ detail.label }}</div>
                  <div class="text-white text-sm font-medium">{{ detail.value }}</div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Core services -->
    <section class="py-24 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
          <p class="section-label mb-4 justify-center">What We Do</p>
          <h2 class="text-slate-900">Our Core Services</h2>
          <p class="mt-3 max-w-2xl mx-auto">Build &amp; Save is majorly dealing in construction work, providing comprehensive services from foundation to entry.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="(svc, i) in services" :key="svc.title" class="bg-white border border-slate-100 p-8 hover:border-brand hover:shadow-xl transition group relative overflow-hidden">
            <div class="absolute top-0 left-0 w-0 h-0.5 bg-brand group-hover:w-full transition-all duration-500"></div>
            <div class="w-12 h-12 flex items-center justify-center bg-slate-900 text-brand mb-5 group-hover:bg-brand group-hover:text-slate-900 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path v-for="(d, pi) in svc.icon.split('|')" :key="pi" stroke-linecap="round" stroke-linejoin="round" :d="d"/>
              </svg>
            </div>
            <h3 class="text-slate-900 font-bold text-base mb-2">{{ svc.title }}</h3>
            <p class="text-slate-500 text-sm">{{ svc.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Mission + Impact -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-16">
          <div>
            <p class="section-label mb-4">Mission</p>
            <h2 class="text-slate-900 mb-6">Building More Than Structures</h2>
            <p class="mb-4 text-base">
              BS Build &amp; Save is committed to exhibiting high-quality work in the construction industry while creating meaningful employment for youth across Uganda.
            </p>
            <p class="text-base">
              Our innovative savings mobilization program enables low-income earners to achieve homeownership by systematically collecting and managing savings until they're ready to build.
            </p>
          </div>

          <div class="bg-slate-900 p-10">
            <p class="section-label mb-6">Our Impact</p>
            <div class="space-y-6">
              <div v-for="impact in impacts" :key="impact.title" class="flex items-start gap-4">
                <span class="mt-1 w-5 h-5 rounded-full bg-brand flex items-center justify-center flex-shrink-0">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-slate-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                  </svg>
                </span>
                <div>
                  <h3 class="text-white font-bold text-sm mb-1">{{ impact.title }}</h3>
                  <p class="text-slate-400 text-sm">{{ impact.body }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Timeline -->
    <section class="py-24 bg-slate-50">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
          <p class="section-label mb-4 justify-center">Timeline</p>
          <h2 class="text-slate-900">Our Journey Since 2021</h2>
        </div>
        <div class="space-y-0">
          <div v-for="(step, i) in timeline" :key="step.year" class="flex gap-8">
            <div class="flex flex-col items-center">
              <div class="w-12 h-12 rounded-full bg-brand text-slate-900 flex items-center justify-center font-black text-sm flex-shrink-0">
                {{ step.year }}
              </div>
              <div v-if="i < timeline.length - 1" class="w-px flex-1 bg-brand/30 my-2"></div>
            </div>
            <div class="pb-10 pt-2">
              <h3 class="text-slate-900 font-bold text-lg mb-2">{{ step.title }}</h3>
              <p class="text-slate-600 text-sm">{{ step.body }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Gallery -->
    <section class="py-24 bg-slate-900">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <p class="section-label mb-4 justify-center">Gallery</p>
          <h2 class="text-white">Our Work in Action</h2>
          <p class="text-slate-400 mt-2">Projects and team across Uganda</p>
        </div>
        <Gallery :limit="12" :columns="3" />
      </div>
    </section>
  </div>
</template>

<script setup>
import Gallery from '../components/Gallery.vue'

const modules = import.meta.glob('../assets/images/*.jpeg', { eager: true })
const imageList = Object.keys(modules).filter(p => !p.includes('logo'))
const heroImage = imageList.length > 0 ? (modules[imageList[3]]?.default || modules[imageList[3]]) : null

const companyDetails = [
  { label: 'Type', value: 'Private Limited Company', icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4' },
  { label: 'Established', value: '2021', icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z' },
  { label: 'Location', value: 'Ndejje Kanabba, Makindye Ssabagabo, Wakiso District, Uganda', icon: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z' },
]

const services = [
  {
    title: 'Residential & Commercial Construction',
    description: 'Full builds from foundation to handover for homes and commercial properties.',
    icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
  },
  {
    title: 'Painting & Design',
    description: 'Professional painting services and compound designing to enhance your property.',
    icon: 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01',
  },
  {
    title: 'Metal Fabrication & Welding',
    description: 'Expert metalwork including fabrication and welding for structural and decorative elements.',
    icon: 'M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z',
  },
  {
    title: 'Plumbing Services',
    description: 'Complete plumbing solutions for residential and commercial properties.',
    icon: 'M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
  },
  {
    title: 'Property Management',
    description: 'Comprehensive property management including buying and selling of land.',
    icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
  },
  {
    title: 'Savings Mobilization Program',
    description: 'Helping low-income earners build their dream homes through our innovative savings program.',
    icon: 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
  },
]

const impacts = [
  { title: 'Youth Employment', body: 'Providing jobs to unskilled, semi-skilled, and skilled youth, addressing high unemployment rates in Uganda.' },
  { title: 'Quality Construction', body: 'Delivering high-quality construction projects across different parts of the country.' },
  { title: 'Homeownership Dreams', body: 'Helping low-income earners realize their dream of owning a home through our savings program.' },
]

const timeline = [
  { year: '2021', title: 'Company Established', body: 'BS Build & Save Construction was founded in Ndejje Kanabba, Makindye Ssabagabo, Wakiso District, with a mission to provide quality construction services while creating employment opportunities.' },
  { year: '→', title: 'Expansion & Growth', body: 'We expanded services to include property management, land sales, and launched our savings mobilization program to help low-income earners build homes.' },
  { year: 'Now', title: 'Ongoing Impact', body: 'Today we work on multiple projects across Uganda, employing more youth and making a positive impact in Uganda\'s construction industry and communities.' },
]
</script>
