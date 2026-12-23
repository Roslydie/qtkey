<template>
    <div class="topline">
        <div class="wrap">
            <span class="status" :class="{ 'is-open': isShopOpen }" data-status>
                <span class="status__dot"></span><span data-status-text>{{ shopStatus }}</span>
            </span>
            <a class="topline__addr" :href="site.mapsHref" data-maps data-track="directions_top" target="_blank" rel="noopener">
                <span data-nap="street">{{ site.address }}</span>, <span data-nap="area">{{ site.area }}</span>
            </a>
            <a :href="site.phoneHref" data-tel data-call-placement="topline" data-track="call_top">
                <span data-nap="phone">{{ site.phoneDisplay }}</span>
            </a>
        </div>
    </div>

    <header class="header" :class="{ 'menu-open': menuOpen }">
        <div class="wrap">
            <RouterLink class="logo" to="/" aria-label="Quick Tire & Key, home" @click="menuOpen = false">
                <span class="logo__main">quick<span class="slash" aria-hidden="true"></span>tire</span>
                <span class="logo__key">&amp; key</span>
            </RouterLink>

            <nav class="nav" aria-label="Main navigation">
                <RouterLink to="/#services">Tires</RouterLink>
                <RouterLink to="/#read-size">Your size</RouterLink>
                <RouterLink to="/#mobile">We come to you</RouterLink>
                <RouterLink to="/#keys">Keys</RouterLink>
                <RouterLink to="/#visit">Visit</RouterLink>
            </nav>

            <a class="btn header__call" :href="site.phoneHref" data-call-placement="header">
                <BrandIcon name="telephone" tone="cobalt" /> Call {{ site.phoneDisplay }}
            </a>

            <button
                class="menu-btn"
                type="button"
                :aria-expanded="menuOpen"
                :aria-label="menuOpen ? 'Close menu' : 'Open menu'"
                @click="menuOpen = !menuOpen"
            >
                <span></span>
            </button>
        </div>
    </header>

    <div class="drawer" :class="{ 'drawer--open': menuOpen }" :aria-hidden="!menuOpen">
        <RouterLink class="drawer__link" to="/#check" @click="menuOpen = false">Check my size</RouterLink>
        <RouterLink class="drawer__link" to="/#services" @click="menuOpen = false">Tires &amp; prices</RouterLink>
        <RouterLink class="drawer__link" to="/#mobile" @click="menuOpen = false">We come to you</RouterLink>
        <RouterLink class="drawer__link" to="/#keys" @click="menuOpen = false">Car keys</RouterLink>
        <RouterLink class="drawer__link" to="/#visit" @click="menuOpen = false">Hours &amp; directions</RouterLink>
        <a class="btn btn--block" :href="site.phoneHref" data-call-placement="drawer" @click="menuOpen = false">
            <BrandIcon name="telephone" tone="cobalt" /> Call {{ site.phoneDisplay }}
        </a>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { RouterLink } from 'vue-router';
import { site } from '../../../config/site.js';
import BrandIcon from './BrandIcon.vue';
import { useShopStatus } from '../useShopStatus.js';

const menuOpen = ref(false);
const { isShopOpen, shopStatus } = useShopStatus();
</script>