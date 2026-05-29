<template>
  <div>
    <!-- Hero — full screen, no property search cluttering it -->
    <Hero />

    <!-- Services section -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl mb-14">
          <p class="section-label mb-4">What We Do</p>
          <h2 class="text-slate-900 mb-4">Comprehensive Construction Services</h2>
          <p>From laying foundations to delivering finished homes — we handle every phase with precision and pride.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-px bg-slate-100">
          <ServiceCard
            v-for="(svc, i) in services"
            :key="svc.title"
            :title="svc.title"
            :description="svc.description"
            :index="i + 1"
            :iconPath="svc.iconPath"
          />
        </div>
      </div>
    </section>

    <!-- Why Choose Us — dark band -->
    <section class="py-20 bg-slate-50 border-y border-slate-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-16 items-center">
          <div>
            <p class="section-label mb-4">Why BS Build &amp; Save</p>
            <h2 class="text-slate-900 mb-6">Built on Trust, Delivered with Excellence</h2>
            <p class="mb-8">
              Since 2021, we have served clients across Uganda — from individual homeowners to property investors — with the same commitment to quality, transparency, and timely delivery.
            </p>
            <ul class="space-y-4">
              <li v-for="point in whyUs" :key="point" class="flex items-start gap-3">
                <span class="mt-1 flex-shrink-0 w-5 h-5 rounded-full bg-brand flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-slate-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                  </svg>
                </span>
                <span class="text-slate-700 text-sm font-medium">{{ point }}</span>
              </li>
            </ul>
            <RouterLink to="/about" class="btn-primary mt-10 inline-flex">
              Our Story
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </RouterLink>
          </div>

          <!-- 2x2 image collage -->
          <div class="grid grid-cols-2 gap-3">
            <img v-for="img in collageImages" :key="img" :src="img" alt="Build & Save project" class="w-full aspect-square object-cover" />
          </div>
        </div>
      </div>
    </section>

    <!-- Stats -->
    <StatsSection />

    <!-- Featured Projects -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
          <div>
            <p class="section-label mb-4">Portfolio</p>
            <h2 class="text-slate-900">Featured Projects</h2>
          </div>
          <RouterLink to="/properties" class="btn-primary whitespace-nowrap">
            View All Projects
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </RouterLink>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <PropertyCard
            v-for="p in featured"
            :key="p.id"
            :image="p.image"
            :title="p.title"
            :location="p.location"
            :tags="p.tags"
          />
        </div>
      </div>
    </section>

    <!-- Gallery -->
    <section class="py-24 bg-slate-900">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
          <div>
            <p class="section-label mb-4">Gallery</p>
            <h2 class="text-white">Our Work in Action</h2>
            <p class="text-slate-400 mt-2">A glimpse of our projects across Uganda</p>
          </div>
          <RouterLink to="/properties" class="btn-outline whitespace-nowrap">
            Full Portfolio
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </RouterLink>
        </div>
        <Gallery :limit="9" :columns="3" />
      </div>
    </section>

    <!-- CTA Banner -->
    <section class="relative py-24 bg-brand overflow-hidden">
      <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, #000 0, #000 1px, transparent 0, transparent 50%); background-size: 20px 20px;"></div>
      </div>
      <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-slate-900 mb-4">Ready to Build Your Dream?</h2>
        <p class="text-slate-800 mb-8 text-lg">Get a free consultation and quote from Uganda's trusted construction specialists.</p>
        <div class="flex flex-wrap justify-center gap-4">
          <RouterLink to="/contact" class="inline-flex items-center gap-2 h-12 px-8 bg-slate-900 text-white text-sm font-bold uppercase tracking-wider hover:bg-dark-800 transition-colors">
            Get Free Quote
          </RouterLink>
          <a href="tel:+256708565732" class="btn-outline !border-slate-900 !text-slate-900 hover:!bg-slate-900 hover:!text-white">
            0708 565 732
          </a>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { RouterLink } from 'vue-router'
import Hero from '../components/Hero.vue'
import PropertyCard from '../components/PropertyCard.vue'
import ServiceCard from '../components/ServiceCard.vue'
import StatsSection from '../components/StatsSection.vue'
import Gallery from '../components/Gallery.vue'

// Completed projects
import completed1 from '../assets/images/completed residetial.jpeg'
import completed2 from '../assets/images/completed5.jpeg'
import completed3 from '../assets/images/completed4.jpeg'
import completed4 from '../assets/images/completed3.jpeg'
import completed5 from '../assets/images/completed34r.jpeg'
import completed6 from '../assets/images/completed2erw.jpeg'
import completed7 from '../assets/images/completedtr2.jpeg'
import completed8 from '../assets/images/completed.jpeg'
import residentialHome from '../assets/images/residetial home.jpeg'
import project1 from '../assets/images/project.jpeg'
import project2 from '../assets/images/statup project.jpeg'
import project3 from '../assets/images/project32.jpeg'
import conceptBuilding from '../assets/images/concept building.jpeg'
import concept2 from '../assets/images/concept2df.jpeg'
import concept3 from '../assets/images/concept3 r.jpeg'

// Interior
import interior1 from '../assets/images/interior.jpeg'
import interior2 from '../assets/images/interior3.jpeg'
import interior3 from '../assets/images/interior 3e.jpeg'
import interior4 from '../assets/images/interior 34.jpeg'

// Collage images for "Why Us" section
const collageImages = [completed1, interior1, completed3, interior4]

const services = [
  {
    title: 'Residential & Commercial Construction',
    description: 'Full-cycle builds — from foundation to handover — for homes, offices, and commercial properties.',
    iconPath: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
  },
  {
    title: 'Land Development & Sales',
    description: 'Curated plots, site acquisition, infrastructure development, and property sales across Uganda.',
    iconPath: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z|M15 11a3 3 0 11-6 0 3 3 0 016 0z',
  },
  {
    title: 'Interior Design & Finishing',
    description: 'Elegant interiors, professional painting, flooring, and compound design to complete every space.',
    iconPath: 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
  },
  {
    title: 'Project Management',
    description: 'End-to-end planning, budgeting, scheduling, and on-site supervision for seamless delivery.',
    iconPath: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
  },
  {
    title: 'Metal Fabrication & Welding',
    description: 'Structural and decorative metalwork — gates, roofing frames, staircases, and more.',
    iconPath: 'M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243zm6.365 6.364a3 3 0 104.243 4.243 3 3 0 00-4.243-4.243zm0-12.728a3 3 0 104.243-4.243 3 3 0 00-4.243 4.243z',
  },
  {
    title: 'Savings Mobilization Program',
    description: 'Helping low-income earners achieve homeownership through our innovative savings program.',
    iconPath: 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
  },
]

const whyUs = [
  'Over 120 successfully completed projects since 2021',
  'Licensed, skilled workforce committed to quality',
  'Transparent pricing with no hidden costs',
  'On-time delivery — every project, every time',
  'After-construction support and warranty',
  'Empowering Uganda\'s youth through employment',
]

const all = [
  { id: 1,  image: completed1,      title: 'Completed Residential Building',    location: 'Ndejje Kanabba',        tags: ['Completed', 'Residential'] },
  { id: 2,  image: completed2,      title: 'Completed Home Project',             location: 'Ndejje Kanabba',        tags: ['Completed', 'Modern'] },
  { id: 3,  image: completed3,      title: 'Completed Residential Construction', location: 'Wakiso District',       tags: ['Completed', 'Construction'] },
  { id: 4,  image: completed4,      title: 'Completed Building Project',         location: 'Wakiso District',       tags: ['Completed', 'Quality'] },
  { id: 5,  image: completed5,      title: 'Residential Development',            location: 'Uganda',                tags: ['Completed', 'Modern'] },
  { id: 6,  image: completed6,      title: 'Completed Home Construction',        location: 'Uganda',                tags: ['Completed', 'Quality'] },
  { id: 7,  image: completed7,      title: 'Completed Residential Project',      location: 'Uganda',                tags: ['Completed', 'Residential'] },
  { id: 8,  image: completed8,      title: 'Completed Construction Project',     location: 'Uganda',                tags: ['Completed', 'Construction'] },
  { id: 9,  image: residentialHome, title: 'Residential Home Project',           location: 'Uganda',                tags: ['Completed', 'Residential'] },
  { id: 10, image: project1,        title: 'Modern Residential Building',        location: 'Ndejje Kanabba',        tags: ['Completed', 'Modern'] },
  { id: 11, image: project2,        title: 'Residential Development Project',    location: 'Ndejje Kanabba',        tags: ['Completed', 'Development'] },
  { id: 12, image: project3,        title: 'Residential Building Project',       location: 'Uganda',                tags: ['Completed', 'Building'] },
  { id: 13, image: conceptBuilding, title: 'Architectural Design Concept',       location: 'Uganda',                tags: ['Design', 'Architecture'] },
  { id: 14, image: concept2,        title: 'Building Design Concept',            location: 'Uganda',                tags: ['Design', 'Concept'] },
  { id: 15, image: concept3,        title: 'Architectural Concept Design',       location: 'Uganda',                tags: ['Design', 'Planning'] },
  { id: 16, image: interior1,       title: 'Modern Living Space Design',         location: 'Ndejje Kanabba',        tags: ['Interior', 'Modern'] },
  { id: 17, image: interior2,       title: 'Bedroom Interior Design',            location: 'Uganda',                tags: ['Interior', 'Bedroom'] },
  { id: 18, image: interior3,       title: 'Interior — Modern Living',           location: 'Uganda',                tags: ['Interior', 'Living'] },
  { id: 19, image: interior4,       title: 'Contemporary Interior Design',       location: 'Uganda',                tags: ['Interior', 'Contemporary'] },
]

const featured = all.slice(0, 6)
</script>
