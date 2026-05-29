<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <div>
      <label for="name" class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2">Full Name</label>
      <input
        id="name"
        v-model="form.name"
        type="text"
        required
        class="w-full px-4 py-3 border border-slate-200 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand bg-white text-slate-900 text-sm transition-colors"
        placeholder="Your name"
      />
    </div>

    <div>
      <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
      <input
        id="email"
        v-model="form.email"
        type="email"
        required
        class="w-full px-4 py-3 border border-slate-200 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand bg-white text-slate-900 text-sm transition-colors"
        placeholder="your.email@example.com"
      />
    </div>

    <div>
      <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
      <input
        id="phone"
        v-model="form.phone"
        type="tel"
        class="w-full px-4 py-3 border border-slate-200 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand bg-white text-slate-900 text-sm transition-colors"
        placeholder="0700 000 000"
      />
    </div>

    <div>
      <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
      <input
        id="subject"
        v-model="form.subject"
        type="text"
        required
        class="w-full px-4 py-3 border border-slate-200 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand bg-white text-slate-900 text-sm transition-colors"
        placeholder="What is this regarding?"
      />
    </div>

    <div>
      <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
      <textarea
        id="message"
        v-model="form.message"
        required
        rows="5"
        class="w-full px-4 py-3 border border-slate-200 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand bg-white text-slate-900 text-sm transition-colors resize-none"
        placeholder="Tell us about your project or inquiry..."
      ></textarea>
    </div>

    <button
      type="submit"
      :disabled="isSubmitting"
      class="w-full h-12 px-6 bg-brand text-slate-900 font-bold text-sm uppercase tracking-wider hover:bg-brand-dark transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
    >
      <svg v-if="!isSubmitting" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
      </svg>
      <svg v-else class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <span>{{ isSubmitting ? 'Sending...' : 'Send Message' }}</span>
    </button>

    <div v-if="submitMessage" :class="submitMessageType === 'success' ? 'text-green-600' : 'text-red-600'" class="text-sm text-center">
      {{ submitMessage }}
    </div>
  </form>
</template>

<script setup>
import { ref } from 'vue'

const form = ref({
  name: '',
  email: '',
  phone: '',
  subject: '',
  message: ''
})

const isSubmitting = ref(false)
const submitMessage = ref('')
const submitMessageType = ref('')

const handleSubmit = async () => {
  isSubmitting.value = true
  submitMessage.value = ''
  
  try {
    const response = await fetch('/api/contact.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(form.value)
    })
    
    const data = await response.json()
    
    if (data.success) {
      submitMessage.value = data.message || 'Thank you for your message! We will get back to you soon.'
      submitMessageType.value = 'success'
      
      // Reset form
      form.value = {
        name: '',
        email: '',
        phone: '',
        subject: '',
        message: ''
      }
    } else {
      submitMessage.value = data.message || 'Sorry, there was an error sending your message. Please try again.'
      submitMessageType.value = 'error'
    }
  } catch (error) {
    console.error('Error submitting form:', error)
    submitMessage.value = 'Sorry, there was an error sending your message. Please try again.'
    submitMessageType.value = 'error'
  } finally {
    isSubmitting.value = false
  }
}
</script>

<style scoped>
/* Additional custom styles if needed */
</style>