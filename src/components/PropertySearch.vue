<template>
  <form @submit.prevent="onSearch" class="grid grid-cols-2 md:grid-cols-6 gap-4 bg-white/98 backdrop-blur-sm p-6 rounded-2xl shadow-2xl border border-white/20">
    <div class="md:col-span-2">
      <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Looking for</label>
      <select 
        v-model="filters.type" 
        class="w-full h-11 px-4 rounded-lg border-2 border-gray-200 bg-white text-gray-700 focus:border-brand focus:ring-2 focus:ring-brand/20 transition-all outline-none hover:border-gray-300"
      >
        <option value="any">Any</option>
        <option value="residential">Residential</option>
        <option value="land">Land</option>
        <option value="interior">Interior Design</option>
        <option value="construction">Construction</option>
        <option value="survey">Survey & Land</option>
        <option value="commercial">Commercial</option>
      </select>
    </div>
    <div>
      <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Location</label>
      <input 
        v-model="filters.location" 
        type="text" 
        placeholder="City, Area" 
        class="w-full h-11 px-4 rounded-lg border-2 border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:border-brand focus:ring-2 focus:ring-brand/20 transition-all outline-none hover:border-gray-300"
      />
    </div>
    <div>
      <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Min Price</label>
      <input 
        v-model.number="filters.minPrice" 
        type="number" 
        min="0" 
        placeholder="0"
        class="w-full h-11 px-4 rounded-lg border-2 border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:border-brand focus:ring-2 focus:ring-brand/20 transition-all outline-none hover:border-gray-300"
      />
    </div>
    <div>
      <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Max Price</label>
      <input 
        v-model.number="filters.maxPrice" 
        type="number" 
        min="0" 
        placeholder="0"
        class="w-full h-11 px-4 rounded-lg border-2 border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:border-brand focus:ring-2 focus:ring-brand/20 transition-all outline-none hover:border-gray-300"
      />
    </div>
    <div class="md:col-span-1 flex items-end">
      <button 
        type="submit" 
        class="w-full h-11 inline-flex justify-center items-center rounded-lg bg-[#f97316] text-white font-semibold hover:bg-[#ea580c] active:scale-[0.98] transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        Search
      </button>
    </div>
  </form>
</template>

<script setup>
import { reactive } from 'vue'

const emit = defineEmits(['update:filters'])
const filters = reactive({ type: 'any', location: '', minPrice: 0, maxPrice: 0 })

function onSearch() {
  emit('update:filters', { ...filters })
}
</script>

<style scoped>
/* Additional custom styling if needed */
select option {
  background-color: white;
  color: #374151;
}
</style>