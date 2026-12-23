<template>
    <div class="site-shell">
        <Navbar />
        <main id="main-content">
            <RouterView v-slot="{ Component }">
                <Transition name="page" mode="out-in">
                    <component :is="Component" />
                </Transition>
            </RouterView>
        </main>
        <SiteFooter v-if="route.name !== 'not-found'" />
        <nav v-if="route.name === 'home' || route.name === 'key-services'" class="actionbar" aria-label="Quick contact">
            <a class="is-primary" :href="site.phoneHref" data-call-placement="mobile-bar" data-track="call_bar">
                <BrandIcon name="telephone" tone="cobalt" /> Call
            </a>
            <a :href="site.smsHref" data-track="sms_bar">
                <BrandIcon name="sms" tone="creme" /> Text
            </a>
            <a :href="site.mapsHref" target="_blank" rel="noopener" data-track="directions_bar">
                <BrandIcon name="itineraire" tone="creme" /> Map
            </a>
        </nav>
    </div>
</template>

<script setup>
import { watch } from 'vue';
import { RouterView, useRoute } from 'vue-router';
import { site } from '../config/site.js';
import BrandIcon from './userpage/Layouts/BrandIcon.vue';
import Navbar from './userpage/Layouts/navbar.vue';
import SiteFooter from './userpage/Layouts/footer.vue';

const route = useRoute();
const defaultDescription = 'Used tires, flat repair, and car keys while you wait in Southwest Philadelphia.';
const siteUrlMeta = document.querySelector('meta[name="site-url"]');

if (!siteUrlMeta?.content) {
    throw new Error('Missing canonical site URL metadata.');
}

const siteUrl = siteUrlMeta.content.replace(/\/+$/, '');

function setMeta(attribute, key, content) {
    let element = document.head.querySelector(`meta[${attribute}="${key}"]`);

    if (!element) {
        element = document.createElement('meta');
        element.setAttribute(attribute, key);
        document.head.append(element);
    }

    element.setAttribute('content', content);
}

watch(() => [route.meta.title, route.meta.description, route.meta.fullTitle, route.meta.robots, route.meta.ogTitle, route.meta.ogDescription, route.path], ([title, description, fullTitle, robots, ogTitle, ogDescription, path]) => {
    document.title = title
        ? fullTitle
            ? title
            : `${title} | Quick Tire & Key`
        : 'Quick Tire & Key | Tires & Key Services in Philadelphia';

    const pageDescription = description || defaultDescription;
    const canonicalPath = path === '/' ? '/' : `/${path.replace(/^\/+|\/+$/g, '')}`;
    const canonicalUrl = new URL(canonicalPath, `${siteUrl}/`).href;
    setMeta('name', 'description', pageDescription);
    setMeta('property', 'og:title', ogTitle || document.title);
    setMeta('property', 'og:description', ogDescription || pageDescription);
    setMeta('property', 'og:image', new URL('/assets/img/og-share.jpg', `${siteUrl}/`).href);
    setMeta('property', 'og:image:alt', 'Quick Tire & Key, 5803 Woodland Ave, Philadelphia, PA 19143');

    if (robots === 'noindex, nofollow') {
        document.head.querySelector('link[rel="canonical"]')?.remove();
        document.head.querySelector('meta[property="og:url"]')?.remove();
    } else {
        setMeta('property', 'og:url', canonicalUrl);
        let canonical = document.head.querySelector('link[rel="canonical"]');

        if (!canonical) {
            canonical = document.createElement('link');
            canonical.setAttribute('rel', 'canonical');
            document.head.append(canonical);
        }

        canonical.setAttribute('href', canonicalUrl);
    }

    if (robots) {
        setMeta('name', 'robots', robots);
    } else {
        document.head.querySelector('meta[name="robots"]')?.remove();
    }
}, { immediate: true });
</script>
