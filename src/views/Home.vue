<template>
  <div>
    <Hero />

    <!-- Services -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl mb-14">
          <p class="section-label mb-4">What We Do</p>
          <h2 class="text-slate-900 mb-4">Comprehensive Construction Services</h2>
          <p>From laying foundations to delivering finished homes — we handle every phase with precision and pride.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-px bg-slate-100">
          <ServiceCard v-for="(svc, i) in services" :key="svc.title" :title="svc.title" :description="svc.description" :index="i + 1" :iconPath="svc.iconPath" />
        </div>
      </div>
    </section>

    <!-- About strip with images -->
    <section class="py-0 bg-slate-50 overflow-hidden">
      <div class="max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-2 min-h-[560px]">
          <!-- Images collage -->
          <div class="grid grid-cols-2 grid-rows-2 h-full min-h-[320px]">
            <div class="overflow-hidden">
              <img :src="collage[0]" alt="Construction project" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" />
            </div>
            <div class="overflow-hidden">
              <img :src="collage[1]" alt="Interior design" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" />
            </div>
            <div class="overflow-hidden">
              <img :src="collage[2]" alt="Land development" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" />
            </div>
            <div class="overflow-hidden bg-brand flex items-center justify-center p-8">
              <div class="text-center">
                <div class="text-5xl font-black text-slate-900">15+</div>
                <div class="text-slate-900 font-bold uppercase tracking-widest text-xs mt-1">Years of Excellence</div>
              </div>
            </div>
          </div>

          <!-- Text -->
          <div class="px-8 lg:px-16 py-16 lg:py-20 flex flex-col justify-center">
            <p class="section-label mb-4">Who We Are</p>
            <h2 class="text-slate-900 mb-6">Built on Trust, Delivered with Excellence</h2>
            <p class="mb-6">
              Since 2018, Vertex Construction Ltd. has served clients across the region — from individual homeowners to major property investors — with an unwavering commitment to quality, transparency, and on-time delivery.
            </p>
            <ul class="space-y-3 mb-10">
              <li v-for="point in whyUs" :key="point" class="flex items-start gap-3">
                <span class="mt-1 flex-shrink-0 w-5 h-5 rounded-full bg-brand flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-slate-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                  </svg>
                </span>
                <span class="text-slate-700 text-sm font-medium">{{ point }}</span>
              </li>
            </ul>
            <RouterLink to="/about" class="btn-primary self-start">
              Our Story
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </RouterLink>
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
          <PropertyCard v-for="p in featured" :key="p.id" :image="p.image" :title="p.title" :location="p.location" :tags="p.tags" />
        </div>
      </div>
    </section>

    <!-- Full-bleed image banner -->
    <div class="relative h-72 overflow-hidden">
      <img :src="bannerImg" alt="Construction site" class="w-full h-full object-cover" />
      <div class="absolute inset-0 bg-slate-900/70 flex items-center justify-center">
        <div class="text-center">
          <p class="text-brand text-sm font-bold uppercase tracking-widest mb-2">Quality You Can See</p>
          <h2 class="text-white text-3xl md:text-5xl font-black">Every Detail. Every Time.</h2>
        </div>
      </div>
    </div>

    <!-- Gallery -->
    <section class="py-24 bg-slate-900">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
          <div>
            <p class="section-label mb-4">Gallery</p>
            <h2 class="text-white">Our Work in Action</h2>
            <p class="text-slate-400 mt-2">A glimpse of our projects across the region</p>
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

    <!-- Testimonial strip -->
    <section class="py-20 bg-slate-50 border-y border-slate-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-8">
          <div v-for="t in testimonials" :key="t.name" class="bg-white p-8 border border-slate-100 hover:border-brand hover:shadow-lg transition">
            <div class="flex gap-1 mb-4">
              <svg v-for="s in 5" :key="s" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-brand" viewBox="0 0 20 20" fill="currentColor">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
            </div>
            <p class="text-slate-600 text-sm leading-relaxed italic mb-5">"{{ t.text }}"</p>
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-brand flex items-center justify-center text-slate-900 font-black text-sm">{{ t.name[0] }}</div>
              <div>
                <div class="text-slate-900 font-bold text-sm">{{ t.name }}</div>
                <div class="text-slate-400 text-xs">{{ t.role }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Banner -->
    <section class="relative py-24 bg-brand overflow-hidden">
      <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, #000 0, #000 1px, transparent 0, transparent 50%); background-size: 20px 20px;"></div>
      </div>
      <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-slate-900 mb-4">Ready to Build Your Dream?</h2>
        <p class="text-slate-800 mb-8 text-lg">Get a free consultation and quote from our team of construction specialists.</p>
        <div class="flex flex-wrap justify-center gap-4">
          <RouterLink to="/contact" class="inline-flex items-center gap-2 h-12 px-8 bg-slate-900 text-white text-sm font-bold uppercase tracking-wider hover:bg-slate-800 transition-colors">
            Get Free Quote
          </RouterLink>
          <a href="tel:+2560700123456" class="inline-flex items-center gap-2 h-12 px-8 border-2 border-slate-900 text-slate-900 text-sm font-bold uppercase tracking-wider hover:bg-slate-900 hover:text-white transition-colors">
            0700 123 456
          </a>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { RouterLink } from 'vue-router'
import Hero        from '../components/Hero.vue'
import PropertyCard from '../components/PropertyCard.vue'
import ServiceCard  from '../components/ServiceCard.vue'
import StatsSection from '../components/StatsSection.vue'
import Gallery      from '../components/Gallery.vue'

import completed1  from '../assets/images/completed residetial.jpeg'
import completed2  from '../assets/images/completed5.jpeg'
import completed3  from '../assets/images/completed4.jpeg'
import completed4  from '../assets/images/completed3.jpeg'
import completed5  from '../assets/images/completed34r.jpeg'
import completed6  from '../assets/images/completed2erw.jpeg'
import completed7  from '../assets/images/completedtr2.jpeg'
import completed8  from '../assets/images/completed.jpeg'
import interior1   from '../assets/images/interior.jpeg'
import interior2   from '../assets/images/interior3.jpeg'
import interior3   from '../assets/images/interior 34.jpeg'
import interior4   from '../assets/images/interior 3e.jpeg'
import project1    from '../assets/images/project.jpeg'
import project2    from '../assets/images/statup project.jpeg'
import project3    from '../assets/images/project32.jpeg'
import concept1    from '../assets/images/concept building.jpeg'
import survey1     from '../assets/images/land development.jpeg'
import bannerImg   from '../assets/images/construction 6.jpeg'

const collage = [completed1, interior1, survey1, interior3]

const services = [
  { title: 'Residential & Commercial Construction', description: 'Full-cycle builds — from foundation to handover — for homes, offices, and commercial properties.', iconPath: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
  { title: 'Land Development & Sales',              description: 'Curated plots, site acquisition, infrastructure development, and property sales across the region.', iconPath: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z|M15 11a3 3 0 11-6 0 3 3 0 016 0z' },
  { title: 'Interior Design & Finishing',           description: 'Elegant interiors, professional painting, flooring, and compound design to complete every space.', iconPath: 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z' },
  { title: 'Project Management',                   description: 'End-to-end planning, budgeting, scheduling, and on-site supervision for seamless delivery.', iconPath: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4' },
  { title: 'Metal Fabrication & Welding',          description: 'Structural and decorative metalwork — gates, roofing frames, staircases, and security features.', iconPath: 'M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z' },
  { title: 'Savings Mobilization Program',         description: 'Helping individuals achieve homeownership through our structured savings and build program.', iconPath: 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z' },
]

const whyUs = [
  'Over 120 successfully completed projects since 2018',
  'Licensed, skilled workforce committed to quality',
  'Transparent pricing with no hidden costs',
  'On-time delivery — every project, every time',
  'After-construction support and warranty',
]

const featured = [
  { id: 1,  image: completed1, title: 'Completed Residential Building',    location: 'Kampala, Uganda',   tags: ['Completed', 'Residential'] },
  { id: 2,  image: completed2, title: 'Modern Home Project',               location: 'Kampala, Uganda',   tags: ['Completed', 'Modern'] },
  { id: 3,  image: interior1,  title: 'Contemporary Interior Design',      location: 'Uganda',            tags: ['Interior', 'Modern'] },
  { id: 4,  image: project1,   title: 'Residential Development',           location: 'Uganda',            tags: ['Completed', 'Quality'] },
  { id: 5,  image: concept1,   title: 'Architectural Concept Design',      location: 'Uganda',            tags: ['Design', 'Architecture'] },
  { id: 6,  image: survey1,    title: 'Land Development Planning',         location: 'Kampala, Uganda',   tags: ['Land', 'Development'] },
]

const testimonials = [
  { name: 'David M.',  role: 'Homeowner', text: 'Vertex Construction built my dream home exactly as I envisioned it. The quality and attention to detail exceeded my expectations. Highly recommended!' },
  { name: 'Sarah K.',  role: 'Property Investor', text: 'Professional team, transparent pricing, and delivered ahead of schedule. My investment property turned out absolutely stunning.' },
  { name: 'James O.',  role: 'Business Owner', text: 'They handled our commercial office fit-out from start to finish. The project management was flawless and the results speak for themselves.' },
]
</script>
