<template>
  <div>
    <!-- Page hero -->
    <section class="relative pt-40 pb-24 bg-slate-900 overflow-hidden">
      <div class="absolute inset-0 opacity-20">
        <img src="../assets/images/completed residetial.jpeg" alt="" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-slate-900/70"></div>
      </div>
      <div class="absolute top-0 right-0 w-1/3 h-1 bg-brand"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="section-label mb-4">Portfolio</p>
        <h1 class="text-white mb-4">Projects &amp; Land</h1>
        <p class="text-slate-300 text-lg max-w-xl">Browse our completed projects, ongoing construction, and available land across Uganda.</p>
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
              'px-5 h-10 text-sm font-semibold uppercase tracking-wider transition-colors',
              activeFilter === cat.value
                ? 'bg-brand text-slate-900'
                : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
            ]"
          >
            {{ cat.label }}
          </button>
          <div class="ml-auto text-sm text-slate-400">{{ filtered.length }} results</div>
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

const activeFilter = ref('all')
const categories = [
  { value: 'all', label: 'All' },
  { value: 'residential', label: 'Residential' },
  { value: 'interior', label: 'Interior' },
  { value: 'construction', label: 'Construction' },
  { value: 'survey', label: 'Land & Survey' },
  { value: 'land', label: 'Land for Sale' },
]

// Construction images (ongoing/active)
import construction1 from '../assets/images/construction1.jpeg'
import construction2 from '../assets/images/construction2.jpeg'
import construction3 from '../assets/images/construction3.jpeg'
import construction4 from '../assets/images/construction4.jpeg'
import construction5 from '../assets/images/construction5.jpeg'
import construction6 from '../assets/images/construction 6.jpeg'
import construction7 from '../assets/images/construction7.jpeg'
import construction8 from '../assets/images/construction8.jpeg'
import construction9 from '../assets/images/construction9.jpeg'
import ongoing1 from '../assets/images/ongoing1.jpeg'
import ongoing2 from '../assets/images/ongoing2.jpeg'
import ongoing3 from '../assets/images/ongoing.jpeg'
import ongoing4 from '../assets/images/ongoing56.jpeg'
import homeConstruction from '../assets/images/home construction.jpeg'

// Interior design images
import interior1 from '../assets/images/interior.jpeg'
import interior2 from '../assets/images/interior3.jpeg'
import interior3 from '../assets/images/interior 3e.jpeg'
import interior4 from '../assets/images/interior 34.jpeg'
import interior5 from '../assets/images/interior 3er.jpeg'
import interior6 from '../assets/images/interior2es.jpeg'
import interior7 from '../assets/images/interiror w2.jpeg'
import floor from '../assets/images/floor.jpeg'

// Project images
import project1 from '../assets/images/project.jpeg'
import project2 from '../assets/images/statup project.jpeg'
import project3 from '../assets/images/project32.jpeg'
import project4 from '../assets/images/project 67 ongoing.jpeg'
import conceptBuilding from '../assets/images/concept building.jpeg'
import concept2 from '../assets/images/concept2df.jpeg'
import concept3 from '../assets/images/concept3 r.jpeg'
import landRenovation from '../assets/images/lqand renovation.jpeg'

// Survey and land development
import survey1 from '../assets/images/land survey w.jpeg'
import survey2 from '../assets/images/land survey.jpeg'
import survey3 from '../assets/images/land development.jpeg'
import survey4 from '../assets/images/land development2.jpeg'
import survey5 from '../assets/images/land survy.jpeg'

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

const all = ref([
  // Residential Construction Projects - Completed
  { id: 1, image: completed1, title: 'Completed Residential Building', location: 'Ndejje Kanabba', type: 'residential', tags: ['Completed', 'Residential', 'Quality Build'] },
  { id: 2, image: completed2, title: 'Completed Home Project', location: 'Ndejje Kanabba', type: 'residential', tags: ['Completed', 'Residential', 'Modern'] },
  { id: 3, image: completed3, title: 'Completed Residential Construction', location: 'Various', type: 'residential', tags: ['Completed', 'Construction', 'Quality'] },
  { id: 4, image: completed4, title: 'Completed Building Project', location: 'Various', type: 'residential', tags: ['Completed', 'Building', 'Quality'] },
  { id: 5, image: completed5, title: 'Completed Residential Development', location: 'Various', type: 'residential', tags: ['Completed', 'Development', 'Modern'] },
  { id: 6, image: completed6, title: 'Completed Home Construction', location: 'Various', type: 'residential', tags: ['Completed', 'Construction', 'Quality'] },
  { id: 7, image: completed7, title: 'Completed Residential Project', location: 'Various', type: 'residential', tags: ['Completed', 'Residential', 'Quality'] },
  { id: 8, image: completed8, title: 'Completed Construction Project', location: 'Various', type: 'residential', tags: ['Completed', 'Construction', 'Quality'] },
  { id: 9, image: residentialHome, title: 'Residential Home Project', location: 'Various', type: 'residential', tags: ['Completed', 'Residential', 'Modern'] },
  { id: 10, image: project1, title: 'Modern Residential Building', location: 'Ndejje Kanabba', type: 'residential', tags: ['Completed', 'Modern', 'Quality Build'] },
  { id: 11, image: project2, title: 'Residential Development Project', location: 'Ndejje Kanabba', type: 'residential', tags: ['Completed', 'Development', 'Modern'] },
  { id: 12, image: project3, title: 'Residential Building Project', location: 'Various', type: 'residential', tags: ['Completed', 'Building', 'Quality'] },
  { id: 13, image: conceptBuilding, title: 'Architectural Design Concept', location: 'Various', type: 'residential', tags: ['Design', 'Planning', 'Architecture'] },
  { id: 14, image: concept2, title: 'Building Design Concept', location: 'Various', type: 'residential', tags: ['Design', 'Concept', 'Planning'] },
  { id: 15, image: concept3, title: 'Architectural Concept Design', location: 'Various', type: 'residential', tags: ['Design', 'Architecture', 'Concept'] },
  
  // Residential Construction - Ongoing
  { id: 16, image: construction2, title: 'Construction in Progress', location: 'Ndejje Kanabba', type: 'residential', tags: ['Ongoing', 'Quality Build', 'Active'] },
  { id: 17, image: construction3, title: 'Ongoing Residential Project', location: 'Greater Kampala', type: 'residential', tags: ['Construction', 'Active', 'Ongoing'] },
  { id: 18, image: project4, title: 'Ongoing Project Development', location: 'Various', type: 'residential', tags: ['Ongoing', 'Project', 'Development'] },
  
  // Interior Design Projects
  { id: 19, image: interior1, title: 'Modern Living Space Design', location: 'Ndejje Kanabba', type: 'interior', tags: ['Interior Design', 'Modern', 'Living Room'] },
  { id: 20, image: interior2, title: 'Bedroom Interior Design', location: 'Various Locations', type: 'interior', tags: ['Interior Design', 'Bedroom', 'Custom'] },
  { id: 21, image: interior3, title: 'Interior Design - Modern Living', location: 'Various Locations', type: 'interior', tags: ['Interior Design', 'Modern', 'Living'] },
  { id: 22, image: interior4, title: 'Interior Design - Contemporary', location: 'Various Locations', type: 'interior', tags: ['Interior Design', 'Contemporary', 'Modern'] },
  { id: 23, image: interior5, title: 'Interior Design - Custom Space', location: 'Various Locations', type: 'interior', tags: ['Interior Design', 'Custom', 'Space'] },
  { id: 24, image: interior6, title: 'Interior Design - Elegant Design', location: 'Various Locations', type: 'interior', tags: ['Interior Design', 'Elegant', 'Custom'] },
  { id: 25, image: interior7, title: 'Interior Design - Modern Style', location: 'Various Locations', type: 'interior', tags: ['Interior Design', 'Modern', 'Style'] },
  { id: 26, image: floor, title: 'Professional Floor Installation', location: 'Various Locations', type: 'interior', tags: ['Flooring', 'Interior', 'Installation'] },
  
  // Construction Services - Ongoing
  { id: 27, image: construction1, title: 'Active Construction Site', location: 'Greater Kampala', type: 'construction', tags: ['Construction', 'Active', 'Ongoing'] },
  { id: 28, image: construction4, title: 'Foundation Work in Progress', location: 'Various', type: 'construction', tags: ['Foundation', 'Construction', 'Active'] },
  { id: 29, image: construction5, title: 'Building Structure Construction', location: 'Various', type: 'construction', tags: ['Structure', 'Construction', 'Active'] },
  { id: 30, image: construction6, title: 'Roofing & Finishing Work', location: 'Various', type: 'construction', tags: ['Roofing', 'Finishing', 'Construction'] },
  { id: 31, image: construction7, title: 'Site Development Work', location: 'Various', type: 'construction', tags: ['Development', 'Active', 'Construction'] },
  { id: 32, image: construction8, title: 'Building Project Progress', location: 'Various', type: 'construction', tags: ['Construction', 'Progress', 'Active'] },
  { id: 33, image: construction9, title: 'Construction Work Site', location: 'Various', type: 'construction', tags: ['Construction', 'Active', 'Quality'] },
  { id: 34, image: ongoing1, title: 'Ongoing Construction Site 1', location: 'Various', type: 'construction', tags: ['Ongoing', 'Construction', 'Active'] },
  { id: 35, image: ongoing2, title: 'Ongoing Construction Site 2', location: 'Various', type: 'construction', tags: ['Ongoing', 'Construction', 'Active'] },
  { id: 36, image: ongoing3, title: 'Active Ongoing Construction', location: 'Various', type: 'construction', tags: ['Ongoing', 'Active', 'Construction'] },
  { id: 37, image: ongoing4, title: 'Construction in Progress', location: 'Various', type: 'construction', tags: ['Ongoing', 'Progress', 'Construction'] },
  { id: 38, image: homeConstruction, title: 'Home Construction in Progress', location: 'Various', type: 'construction', tags: ['Home Construction', 'Ongoing', 'Active'] },
  { id: 39, image: landRenovation, title: 'Land Renovation Project', location: 'Various', type: 'construction', tags: ['Renovation', 'Land', 'Development'] },
  
  // Survey & Land Services
  { id: 40, image: survey1, title: 'Professional Land Survey Service', location: 'Central Region', type: 'survey', tags: ['Survey', 'Field Work', 'Professional'] },
  { id: 41, image: survey2, title: 'Land Survey Work', location: 'Various', type: 'survey', tags: ['Survey', 'Professional', 'Field Work'] },
  { id: 42, image: survey3, title: 'Land Development Planning', location: 'Greater Kampala', type: 'survey', tags: ['Planning', 'Development', 'Land'] },
  { id: 43, image: survey4, title: 'Land Development Project', location: 'Various', type: 'survey', tags: ['Development', 'Land', 'Planning'] },
  { id: 44, image: survey5, title: 'Land Survey & Planning', location: 'Various', type: 'survey', tags: ['Survey', 'Planning', 'Land'] },
  
  // Land for Sale
  { id: 45, image: survey2, title: 'Prime 2 Acre Plot', location: 'Wakiso District', type: 'land', tags: ['2 Acres', 'Titled', 'Prime Location', 'Ready'] },
  { id: 46, image: survey1, title: 'Gated 1/2 Acre Plot', location: 'Makindye Ssabagabo', type: 'land', tags: ['0.5 Acre', 'Gated', 'Ready', 'Titled'] },
  { id: 47, image: survey3, title: 'Development Ready 1 Acre Plot', location: 'Ndejje Kanabba', type: 'land', tags: ['1 Acre', 'Titled', 'Development Ready', 'Prime'] },
])

const filtered = computed(() =>
  activeFilter.value === 'all'
    ? all.value
    : all.value.filter(p => p.type === activeFilter.value)
)
</script>