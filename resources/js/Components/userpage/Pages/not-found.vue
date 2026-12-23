<template>
    <section class="section section--cobalt">
        <div class="wrap">
            <p class="eyebrow"><span class="slash" aria-hidden="true"></span>404</p>
            <h1>This page took a detour.</h1>
            <p>The page you’re looking for isn’t here. Head back to the tire shop or give us a call.</p>
            <div class="actions">
                <RouterLink class="btn btn--cream" to="/">Back to home</RouterLink>
                <a class="btn btn--ghost" :href="site.phoneHref" data-call-placement="not-found">
                    <BrandIcon name="telephone" tone="creme" /> {{ site.phoneDisplay }}
                </a>
            </div>
        </div>
    </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import { site } from '../../../config/site.js';
import BrandIcon from '../Layouts/BrandIcon.vue';
</script>
