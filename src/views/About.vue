<template>
  <div>
    <!-- Hero -->
    <section class="relative pt-40 pb-0 overflow-hidden min-h-[70vh] flex items-end">
      <div class="absolute inset-0">
        <img :src="heroImg" alt="Vertex Construction" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-slate-900/20"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 to-transparent"></div>
      </div>
      <div class="absolute top-0 right-0 w-2/5 h-1 bg-brand"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 w-full">
        <p class="section-label mb-4">Our Story</p>
        <h1 class="text-white mb-4">About Vertex Construction</h1>
        <p class="text-slate-300 text-lg max-w-xl">Building dreams, one project at a time since 2018.</p>
      </div>
    </section>

    <!-- Company story + image -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div>
            <p class="section-label mb-4">Who We Are</p>
            <h2 class="text-slate-900 mb-6">Built from the Ground Up</h2>
            <p class="mb-4">
              Vertex Construction Ltd. is a privately-owned construction and property development company established in <strong>2018</strong>. We are dedicated to delivering high-quality construction services while creating sustainable employment and building communities that last.
            </p>
            <p class="mb-6">
              Our mission goes beyond construction — we empower clients by making quality builds accessible and helping individuals achieve their homeownership dreams through our structured savings program.
            </p>
            <div class="grid grid-cols-2 gap-4 mt-8">
              <div v-for="stat in miniStats" :key="stat.label" class="border border-slate-100 p-5 hover:border-brand transition-colors group">
                <div class="text-3xl font-black text-brand mb-1 group-hover:scale-110 transition-transform inline-block">{{ stat.value }}</div>
                <div class="text-xs font-bold uppercase tracking-widest text-slate-500">{{ stat.label }}</div>
              </div>
            </div>
          </div>

          <!-- Right: stacked images -->
          <div class="relative">
            <img :src="storyImg1" alt="Our team at work" class="w-full aspect-[4/3] object-cover shadow-xl" />
            <div class="absolute -bottom-6 -left-6 w-48 h-48 overflow-hidden shadow-2xl border-4 border-white hidden md:block">
              <img :src="storyImg2" alt="Completed project" class="w-full h-full object-cover" />
            </div>
            <div class="absolute top-6 -right-4 bg-slate-900 text-white px-5 py-3 shadow-xl hidden md:block">
              <div class="text-brand font-black text-2xl">Est. 2018</div>
              <div class="text-xs text-slate-400 uppercase tracking-widest">Kampala, Uganda</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Core Services -->
    <section class="py-24 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
          <p class="section-label mb-4 justify-center">What We Do</p>
          <h2 class="text-slate-900">Our Core Services</h2>
          <p class="mt-3 max-w-2xl mx-auto">From foundation to finish — comprehensive construction services under one roof.</p>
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

    <!-- Mission + Impact side by side with image -->
    <section class="py-0 overflow-hidden">
      <div class="grid lg:grid-cols-2 min-h-[500px]">
        <!-- Image -->
        <div class="relative overflow-hidden min-h-[300px]">
          <img :src="missionImg" alt="Building communities" class="w-full h-full object-cover" />
          <div class="absolute inset-0 bg-slate-900/40"></div>
          <div class="absolute inset-0 flex items-center justify-center p-10">
            <blockquote class="text-center">
              <p class="text-white text-2xl font-bold italic leading-relaxed">"We don't just build structures — we build futures."</p>
              <footer class="mt-4 text-brand font-semibold text-sm uppercase tracking-widest">— Vertex Construction</footer>
            </blockquote>
          </div>
        </div>
        <!-- Content -->
        <div class="bg-slate-900 px-8 lg:px-16 py-16 flex flex-col justify-center">
          <p class="section-label mb-4">Our Purpose</p>
          <h2 class="text-white mb-6">Mission &amp; Impact</h2>
          <div class="space-y-5">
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
    </section>

    <!-- Timeline -->
    <section class="py-24 bg-slate-50">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
          <p class="section-label mb-4 justify-center">Timeline</p>
          <h2 class="text-slate-900">Our Journey Since 2018</h2>
        </div>
        <div class="space-y-0">
          <div v-for="(step, i) in timeline" :key="step.year" class="flex gap-8">
            <div class="flex flex-col items-center">
              <div class="w-12 h-12 rounded-full bg-brand text-slate-900 flex items-center justify-center font-black text-xs flex-shrink-0">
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
          <p class="text-slate-400 mt-2">Projects across Uganda and East Africa</p>
        </div>
        <Gallery :limit="12" :columns="3" />
      </div>
    </section>
  </div>
</template>

<script setup>
import Gallery from '../components/Gallery.vue'

import heroImg   from '../assets/images/construction 6.jpeg'
import storyImg1 from '../assets/images/completed residetial.jpeg'
import storyImg2 from '../assets/images/interior.jpeg'
import missionImg from '../assets/images/construction1.jpeg'

const miniStats = [
  { value: '120+', label: 'Projects Completed' },
  { value: '300+', label: 'Happy Clients' },
  { value: '450+', label: 'Acres Developed' },
  { value: '15+',  label: 'Yrs Experience' },
]

const services = [
  { title: 'Residential & Commercial Construction', description: 'Full builds from foundation to handover for homes and commercial properties.', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
  { title: 'Painting & Finishing',                  description: 'Professional painting services and compound designing to enhance your property.', icon: 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01' },
  { title: 'Metal Fabrication & Welding',           description: 'Expert metalwork including fabrication and welding for structural and decorative elements.', icon: 'M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z' },
  { title: 'Plumbing Services',                     description: 'Complete plumbing installations and repairs for residential and commercial properties.', icon: 'M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z' },
  { title: 'Property Management',                   description: 'Comprehensive management services including acquisition, maintenance, and sales.', icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4' },
  { title: 'Savings Mobilization Program',          description: 'Helping individuals build their dream homes through our structured savings program.', icon: 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z' },
]

const impacts = [
  { title: 'Youth Employment',     body: 'Creating jobs for unskilled, semi-skilled, and skilled youth, addressing high unemployment rates in the region.' },
  { title: 'Quality Construction', body: 'Delivering high-quality construction across residential, commercial, and industrial sectors.' },
  { title: 'Homeownership Access', body: 'Helping low-income earners realize their dream of owning a home through our savings mobilization program.' },
  { title: 'Community Building',   body: 'Developing sustainable communities through responsible construction and land development.' },
]

const timeline = [
  { year: '2018', title: 'Company Founded', body: 'Vertex Construction Ltd. was established with a mission to provide quality construction services while creating meaningful employment opportunities.' },
  { year: '2020', title: 'Expansion & Growth', body: 'Expanded services to include property management, land acquisition, and launched the savings mobilization program to help low-income earners build homes.' },
  { year: '2022', title: 'Portfolio Milestone', body: 'Surpassed 80 completed projects and 200+ satisfied clients. Expanded the team and enhanced project management capabilities.' },
  { year: 'Now',  title: 'Ongoing Excellence', body: 'Today we continue delivering outstanding projects across the region, growing our portfolio and empowering communities through construction.' },
]
</script>
