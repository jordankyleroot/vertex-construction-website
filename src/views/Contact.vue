<template>
  <div>
    <!-- Hero -->
    <section class="relative pt-40 pb-0 overflow-hidden min-h-[55vh] flex items-end">
      <div class="absolute inset-0">
        <img :src="heroImg" alt="Contact Vertex Construction" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-slate-900/20"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 to-transparent"></div>
      </div>
      <div class="absolute top-0 right-0 w-2/5 h-1 bg-brand"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 w-full">
        <p class="section-label mb-4">Get In Touch</p>
        <h1 class="text-white mb-4">Contact Us</h1>
        <p class="text-slate-300 text-lg max-w-xl">We'd love to hear about your project. Reach out and our team will respond within 24 hours.</p>
      </div>
    </section>

    <!-- Quick contact strip -->
    <section class="bg-brand py-8">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-6">
          <a v-for="item in quickContact" :key="item.label" :href="item.href" class="flex items-center gap-4 group">
            <div class="w-12 h-12 bg-slate-900 flex items-center justify-center flex-shrink-0 group-hover:bg-white transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" :d="item.icon"/>
              </svg>
            </div>
            <div>
              <div class="text-xs font-bold uppercase tracking-widest text-slate-700">{{ item.label }}</div>
              <div class="text-slate-900 font-bold text-sm">{{ item.value }}</div>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Main contact section -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16">

          <!-- Form -->
          <div>
            <p class="section-label mb-6">Send a Message</p>
            <h2 class="text-slate-900 mb-8">Tell Us About Your Project</h2>
            <div class="bg-slate-50 border border-slate-100 p-8">
              <ContactForm />
            </div>
          </div>

          <!-- Info + map -->
          <div>
            <p class="section-label mb-6">Office Information</p>
            <h2 class="text-slate-900 mb-8">Find Us</h2>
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
            <div class="overflow-hidden border border-slate-200 h-64">
              <iframe
                title="Kampala Map"
                src="https://maps.google.com/maps?q=Kampala,+Uganda&t=&z=13&ie=UTF8&iwloc=&output=embed"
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
import heroImg from '../assets/images/contact.jpeg'

const quickContact = [
  { label: 'Call Us',       value: '0700 123 456',                  href: 'tel:+2560700123456',                   icon: 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z' },
  { label: 'Email Us',      value: 'info@vertexconstruction.co.ug', href: 'mailto:info@vertexconstruction.co.ug', icon: 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' },
  { label: 'Visit Us',      value: 'Plot 23, Construction Ave, Kampala', href: '#',                               icon: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z' },
]

const contactInfo = [
  {
    label: 'Phone',
    icon: 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
    value: '<a href="tel:+2560700123456" class="hover:text-brand transition">0700 123 456</a> &nbsp;/&nbsp; <a href="tel:+2560712345678" class="hover:text-brand transition">0712 345 678</a>',
  },
  {
    label: 'Email',
    icon: 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
    value: '<a href="mailto:info@vertexconstruction.co.ug" class="hover:text-brand transition">info@vertexconstruction.co.ug</a>',
  },
  {
    label: 'Location',
    icon: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
    value: 'Plot 23, Construction Avenue<br />Kampala, Uganda',
  },
  {
    label: 'Office Hours',
    icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
    value: 'Monday – Friday: 8:00 AM – 6:00 PM<br />Saturday: 9:00 AM – 2:00 PM',
  },
]
</script>
