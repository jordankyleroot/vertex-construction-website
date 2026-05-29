import { createRouter, createWebHistory } from 'vue-router';

const Home = () => import('../views/Home.vue');
const About = () => import('../views/About.vue');
const Services = () => import('../views/Services.vue');
const PropertyList = () => import('../views/PropertyList.vue');
const Contact = () => import('../views/Contact.vue');

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'Home', component: Home },
    { path: '/about', name: 'About', component: About },
    { path: '/services', name: 'Services', component: Services },
    { path: '/properties', name: 'PropertyList', component: PropertyList },
    { path: '/contact', name: 'Contact', component: Contact },
  ],
  scrollBehavior() {
    return { top: 0 };
  },
});

export default router;