<template>
  <div>
    <!-- Hero -->
    <section class="relative pt-40 pb-0 overflow-hidden min-h-[55vh] flex items-end">
      <div class="absolute inset-0">
        <img :src="heroImg" alt="Vertex Construction Projects" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-slate-900/20"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 to-transparent"></div>
      </div>
      <div class="absolute top-0 right-0 w-2/5 h-1 bg-brand"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 w-full">
        <p class="section-label mb-4">Portfolio</p>
        <h1 class="text-white mb-4">Projects &amp; Land</h1>
        <p class="text-slate-300 text-lg max-w-xl">Browse our completed projects, ongoing builds, and available land across the region.</p>
      </div>
    </section>

    <!-- Filter + Grid -->
    <section class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Filter bar -->
        <div class="flex flex-wrap items-center gap-3 mb-10 pb-8 border-b border-slate-100">
          <button
            v-for="cat in categories" :key="cat.value"
            @click="activeFilter = cat.value"
            :class="[
              'px-5 h-10 text-xs font-bold uppercase tracking-wider transition-colors',
              activeFilter === cat.value
                ? 'bg-brand text-slate-900'
                : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
            ]"
          >
            {{ cat.label }}
          </button>
          <div class="ml-auto text-sm text-slate-400 font-medium">{{ filtered.length }} results</div>
        </div>

        <!-- Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <PropertyCard
            v-for="p in filtered" :key="p.id"
            :image="p.image" :title="p.title" :location="p.location"
            :price="p.price" :tags="p.tags"
          />
        </div>

        <div v-if="filtered.length === 0" class="py-24 text-center text-slate-400">
          No projects found for this category.
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import PropertyCard from '../components/PropertyCard.vue'

import heroImg      from '../assets/images/completed residetial.jpeg'

// Construction images
import construction1 from '../assets/images/construction1.jpeg'
import construction2 from '../assets/images/construction2.jpeg'
import construction3 from '../assets/images/construction3.jpeg'
import construction4 from '../assets/images/construction4.jpeg'
import construction5 from '../assets/images/construction5.jpeg'
import construction6 from '../assets/images/construction 6.jpeg'
import construction7 from '../assets/images/construction7.jpeg'
import construction8 from '../assets/images/construction8.jpeg'
import construction9 from '../assets/images/construction9.jpeg'
import ongoing1      from '../assets/images/ongoing1.jpeg'
import ongoing2      from '../assets/images/ongoing2.jpeg'
import ongoing3      from '../assets/images/ongoing.jpeg'
import ongoing4      from '../assets/images/ongoing56.jpeg'
import homeConst     from '../assets/images/home construction.jpeg'
import interior1     from '../assets/images/interior.jpeg'
import interior2     from '../assets/images/interior3.jpeg'
import interior3     from '../assets/images/interior 3e.jpeg'
import interior4     from '../assets/images/interior 34.jpeg'
import interior5     from '../assets/images/interior 3er.jpeg'
import interior6     from '../assets/images/interior2es.jpeg'
import interior7     from '../assets/images/interiror w2.jpeg'
import floor         from '../assets/images/floor.jpeg'
import project1      from '../assets/images/project.jpeg'
import project2      from '../assets/images/statup project.jpeg'
import project3      from '../assets/images/project32.jpeg'
import project4      from '../assets/images/project 67 ongoing.jpeg'
import concept1      from '../assets/images/concept building.jpeg'
import concept2      from '../assets/images/concept2df.jpeg'
import concept3      from '../assets/images/concept3 r.jpeg'
import landRen       from '../assets/images/lqand renovation.jpeg'
import survey1       from '../assets/images/land survey w.jpeg'
import survey2       from '../assets/images/land survey.jpeg'
import survey3       from '../assets/images/land development.jpeg'
import survey4       from '../assets/images/land development2.jpeg'
import survey5       from '../assets/images/land survy.jpeg'
import completed1    from '../assets/images/completed residetial.jpeg'
import completed2    from '../assets/images/completed5.jpeg'
import completed3    from '../assets/images/completed4.jpeg'
import completed4    from '../assets/images/completed3.jpeg'
import completed5    from '../assets/images/completed34r.jpeg'
import completed6    from '../assets/images/completed2erw.jpeg'
import completed7    from '../assets/images/completedtr2.jpeg'
import completed8    from '../assets/images/completed.jpeg'
import residHome     from '../assets/images/residetial home.jpeg'

const activeFilter = ref('all')
const categories = [
  { value: 'all',          label: 'All Projects' },
  { value: 'residential',  label: 'Residential' },
  { value: 'interior',     label: 'Interior' },
  { value: 'construction', label: 'Construction' },
  { value: 'survey',       label: 'Land & Survey' },
  { value: 'land',         label: 'Land for Sale' },
]

const all = ref([
  { id: 1,  image: completed1,  title: 'Completed Residential Building',     location: 'Kampala, Uganda',  type: 'residential',  tags: ['Completed', 'Residential'] },
  { id: 2,  image: completed2,  title: 'Modern Home Project',                location: 'Kampala, Uganda',  type: 'residential',  tags: ['Completed', 'Modern'] },
  { id: 3,  image: completed3,  title: 'Residential Construction',           location: 'Uganda',           type: 'residential',  tags: ['Completed', 'Quality'] },
  { id: 4,  image: completed4,  title: 'Completed Building Project',         location: 'Uganda',           type: 'residential',  tags: ['Completed', 'Building'] },
  { id: 5,  image: completed5,  title: 'Residential Development',            location: 'Uganda',           type: 'residential',  tags: ['Completed', 'Modern'] },
  { id: 6,  image: completed6,  title: 'Home Construction — Completed',      location: 'Uganda',           type: 'residential',  tags: ['Completed', 'Quality'] },
  { id: 7,  image: completed7,  title: 'Residential Project',                location: 'Uganda',           type: 'residential',  tags: ['Completed', 'Residential'] },
  { id: 8,  image: completed8,  title: 'Construction Project — Delivered',   location: 'Uganda',           type: 'residential',  tags: ['Completed', 'Construction'] },
  { id: 9,  image: residHome,   title: 'Residential Home Project',           location: 'Uganda',           type: 'residential',  tags: ['Completed', 'Residential'] },
  { id: 10, image: project1,    title: 'Modern Residential Building',        location: 'Kampala, Uganda',  type: 'residential',  tags: ['Completed', 'Modern'] },
  { id: 11, image: project2,    title: 'Residential Development Project',    location: 'Kampala, Uganda',  type: 'residential',  tags: ['Completed', 'Development'] },
  { id: 12, image: project3,    title: 'Residential Building Project',       location: 'Uganda',           type: 'residential',  tags: ['Completed', 'Building'] },
  { id: 13, image: concept1,    title: 'Architectural Design Concept',       location: 'Uganda',           type: 'residential',  tags: ['Design', 'Architecture'] },
  { id: 14, image: concept2,    title: 'Building Design Concept',            location: 'Uganda',           type: 'residential',  tags: ['Design', 'Concept'] },
  { id: 15, image: concept3,    title: 'Architectural Concept Design',       location: 'Uganda',           type: 'residential',  tags: ['Design', 'Planning'] },
  { id: 16, image: interior1,   title: 'Modern Living Space Design',         location: 'Kampala, Uganda',  type: 'interior',     tags: ['Interior', 'Modern'] },
  { id: 17, image: interior2,   title: 'Bedroom Interior Design',            location: 'Uganda',           type: 'interior',     tags: ['Interior', 'Bedroom'] },
  { id: 18, image: interior3,   title: 'Interior — Modern Living',           location: 'Uganda',           type: 'interior',     tags: ['Interior', 'Living'] },
  { id: 19, image: interior4,   title: 'Contemporary Interior Design',       location: 'Uganda',           type: 'interior',     tags: ['Interior', 'Contemporary'] },
  { id: 20, image: interior5,   title: 'Custom Space Design',                location: 'Uganda',           type: 'interior',     tags: ['Interior', 'Custom'] },
  { id: 21, image: interior6,   title: 'Elegant Interior Design',            location: 'Uganda',           type: 'interior',     tags: ['Interior', 'Elegant'] },
  { id: 22, image: interior7,   title: 'Modern Style Interior',              location: 'Uganda',           type: 'interior',     tags: ['Interior', 'Modern'] },
  { id: 23, image: floor,       title: 'Professional Floor Installation',    location: 'Uganda',           type: 'interior',     tags: ['Flooring', 'Interior'] },
  { id: 24, image: construction1, title: 'Active Construction Site',         location: 'Kampala, Uganda',  type: 'construction', tags: ['Ongoing', 'Construction'] },
  { id: 25, image: construction2, title: 'Foundation Work in Progress',      location: 'Uganda',           type: 'construction', tags: ['Foundation', 'Active'] },
  { id: 26, image: construction3, title: 'Building Structure Construction',  location: 'Uganda',           type: 'construction', tags: ['Structure', 'Active'] },
  { id: 27, image: construction4, title: 'Roofing & Finishing Work',         location: 'Uganda',           type: 'construction', tags: ['Roofing', 'Construction'] },
  { id: 28, image: construction5, title: 'Construction Activity',            location: 'Uganda',           type: 'construction', tags: ['Active', 'Construction'] },
  { id: 29, image: construction6, title: 'Ongoing Construction Project',     location: 'Uganda',           type: 'construction', tags: ['Ongoing', 'Active'] },
  { id: 30, image: construction7, title: 'Site Development Work',            location: 'Uganda',           type: 'construction', tags: ['Development', 'Active'] },
  { id: 31, image: construction8, title: 'Building Project Progress',        location: 'Uganda',           type: 'construction', tags: ['Construction', 'Progress'] },
  { id: 32, image: construction9, title: 'Construction Work Site',           location: 'Uganda',           type: 'construction', tags: ['Construction', 'Active'] },
  { id: 33, image: ongoing1,    title: 'Ongoing Construction Site A',        location: 'Uganda',           type: 'construction', tags: ['Ongoing', 'Construction'] },
  { id: 34, image: ongoing2,    title: 'Ongoing Construction Site B',        location: 'Uganda',           type: 'construction', tags: ['Ongoing', 'Construction'] },
  { id: 35, image: ongoing3,    title: 'Active Ongoing Construction',        location: 'Uganda',           type: 'construction', tags: ['Ongoing', 'Active'] },
  { id: 36, image: ongoing4,    title: 'Construction in Progress',           location: 'Uganda',           type: 'construction', tags: ['Ongoing', 'Progress'] },
  { id: 37, image: project4,    title: 'Ongoing Project Development',        location: 'Uganda',           type: 'construction', tags: ['Ongoing', 'Development'] },
  { id: 38, image: homeConst,   title: 'Home Construction in Progress',      location: 'Uganda',           type: 'construction', tags: ['Home', 'Ongoing'] },
  { id: 39, image: landRen,     title: 'Land Renovation Project',            location: 'Uganda',           type: 'construction', tags: ['Renovation', 'Land'] },
  { id: 40, image: survey1,     title: 'Professional Land Survey',           location: 'Kampala, Uganda',  type: 'survey',       tags: ['Survey', 'Professional'] },
  { id: 41, image: survey2,     title: 'Land Survey Work',                   location: 'Uganda',           type: 'survey',       tags: ['Survey', 'Field Work'] },
  { id: 42, image: survey3,     title: 'Land Development Planning',          location: 'Kampala, Uganda',  type: 'survey',       tags: ['Planning', 'Development'] },
  { id: 43, image: survey4,     title: 'Land Development Project',           location: 'Uganda',           type: 'survey',       tags: ['Development', 'Land'] },
  { id: 44, image: survey5,     title: 'Land Survey & Planning',             location: 'Uganda',           type: 'survey',       tags: ['Survey', 'Planning'] },
  { id: 45, image: survey2,     title: 'Prime 2-Acre Plot',                  location: 'Kampala, Uganda',  type: 'land',         tags: ['2 Acres', 'Titled', 'Ready'] },
  { id: 46, image: survey1,     title: 'Half-Acre Gated Plot',               location: 'Kampala, Uganda',  type: 'land',         tags: ['0.5 Acre', 'Gated', 'Titled'] },
  { id: 47, image: survey3,     title: 'Development-Ready 1-Acre Plot',      location: 'Uganda',           type: 'land',         tags: ['1 Acre', 'Titled', 'Prime'] },
])

const filtered = computed(() =>
  activeFilter.value === 'all'
    ? all.value
    : all.value.filter(p => p.type === activeFilter.value)
)
</script>
