<template>
  <div>
    <!-- Hero -->
    <section class="relative pt-40 pb-24 bg-slate-900 overflow-hidden">
      <div class="absolute inset-0 opacity-20">
        <img src="../assets/images/contact.jpeg" alt="" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-slate-900/70"></div>
      </div>
      <div class="absolute top-0 right-0 w-1/3 h-1 bg-brand"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="section-label mb-4">Get In Touch</p>
        <h1 class="text-white mb-4">Contact Us</h1>
        <p class="text-slate-300 text-lg max-w-xl">We'd love to discuss your project. Send us a message and our team will respond promptly.</p>
      </div>
    </section>

    <!-- Contact grid -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16">

          <!-- Form -->
          <div>
            <p class="section-label mb-6">Send a Message</p>
            <div class="bg-slate-50 border border-slate-100 p-8">
              <ContactForm />
            </div>
          </div>

          <!-- Info -->
          <div>
            <p class="section-label mb-6">Office Information</p>
            <ul class="space-y-4 mb-8">
              <li v-for="info in contactInfo" :key="info.label" class="flex items-start gap-4 p-5 border border-slate-100 hover:border-brand hover:shadow-md transition group">
                <div class="w-10 h-10 flex items-center justify-center bg-slate-900 text-brand flex-shrink-0 group-hover:bg-brand group-hover:text-slate-900 transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="info.icon"/>
                  </svg>
                </div>
                <div>
                  <div class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-1">{{ info.label }}</div>
                  <div class="text-slate-900 font-medium text-sm" v-html="info.value"></div>
                </div>
              </li>
            </ul>

            <!-- Map -->
            <div class="overflow-hidden border border-slate-200 h-72">
              <iframe
                title="Map"
                src="https://maps.google.com/maps?q=Ndejje+Kanabba,+Uganda&t=&z=13&ie=UTF8&iwloc=&output=embed"
                class="w-full h-full"
              ></iframe>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import ContactForm from '../components/ContactForm.vue'

const contactInfo = [
  {
    label: 'Phone',
    icon: 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
    value: '<a href="tel:+256708565732" class="hover:text-brand transition">0708 565 732</a> / <a href="tel:+256765288930" class="hover:text-brand transition">0765 288 930</a>',
  },
  {
    label: 'Email',
    icon: 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
    value: '<a href="mailto:buildandsaveconstructioncompany@gmail.com" class="hover:text-brand transition break-all">buildandsaveconstructioncompany@gmail.com</a>',
  },
  {
    label: 'Location',
    icon: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
    value: 'Ndejje Kanabba, Makindye Ssabagabo, Wakiso District, Uganda',
  },
  {
    label: 'Main Office',
    icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
    value: 'Royal High Heights',
  },
]
</script>
