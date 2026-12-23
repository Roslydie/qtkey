import { createRouter, createWebHistory } from 'vue-router';
import HomePage from '../userpage/Pages/home.vue';
import KeyServicesPage from '../userpage/Pages/key-services.vue';
import NotFoundPage from '../userpage/Pages/not-found.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            name: 'home',
            component: HomePage,
            meta: {
                title: 'Quick Tire & Key | Used Tires & Flat Repair in Southwest Philadelphia',
                fullTitle: true,
                description: 'Used tires inspected, mounted & balanced from $55. Flat repair from $25. Call or text Quick Tire & Key on Woodland Ave, Southwest Philadelphia: your size, your total price and your time in under 60 seconds.',
                ogTitle: 'Quick Tire & Key | Your size. Your price. Your time.',
                ogDescription: 'Used tires & flat repair in Southwest Philly. Total price, mounted & balanced, confirmed in under 60 seconds.',
            },
        },
        {
            path: '/keys',
            name: 'key-services',
            component: KeyServicesPage,
            meta: {
                title: 'Car Keys While You Wait | Quick Tire & Key, Southwest Philadelphia',
                fullTitle: true,
                description: 'Key fob battery, new shell, transponder and smart key copies done at the counter while your tire is mounted. Shop customer offer: $20 off a key copy.',
                ogTitle: 'Car keys while you wait | Quick Tire & Key',
                ogDescription: 'Key fob batteries, new shells and key copies, done at the counter while we work on your tire.',
            },
        },
        {
            path: '/keys.html',
            redirect: '/keys',
        },
        {
            path: '/:pathMatch(.*)*',
            name: 'not-found',
            component: NotFoundPage,
            meta: {
                title: 'This Page Took a Detour | Quick Tire & Key',
                fullTitle: true,
                description: 'The page you requested could not be found. Contact Quick Tire & Key in Southwest Philadelphia.',
                robots: 'noindex, nofollow',
            },
        },
    ],
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) {
            return savedPosition;
        }

        if (to.hash) {
            return { el: to.hash, behavior: 'smooth' };
        }

        return { top: 0 };
    },
});

export default router;