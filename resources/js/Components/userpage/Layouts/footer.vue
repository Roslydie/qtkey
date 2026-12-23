<template>
    <footer class="footer">
        <div class="wrap">
            <p class="footer__big">
                <span>your size<span class="slash"></span></span>
                <span>your price<span class="slash"></span></span>
                <span>your time.</span>
            </p>
            <div class="footer__grid">
                <div>
                    <RouterLink class="logo" to="/" style="align-items:flex-start">
                        <span class="logo__main">quick<span class="slash"></span>tire</span>
                        <span class="logo__key" style="align-self:flex-end">&amp; key</span>
                    </RouterLink>
                    <p class="footer__intro">The neighborhood tire shop of Southwest Philadelphia. Used tires, flat repair, and car keys while you wait.</p>
                </div>
                <div>
                    <h4>Tires</h4>
                    <ul>
                        <li><RouterLink to="/#services">Used tires</RouterLink></li>
                        <li><RouterLink to="/#services">Flat repair</RouterLink></li>
                        <li><RouterLink to="/#services">New tires</RouterLink></li>
                        <li><RouterLink to="/#mobile">Mobile service</RouterLink></li>
                    </ul>
                </div>
                <div>
                    <h4>More</h4>
                    <ul>
                        <li><RouterLink to="/keys">Car keys</RouterLink></li>
                        <li><RouterLink to="/#read-size">Read your tire size</RouterLink></li>
                        <li><RouterLink to="/#faq">Questions</RouterLink></li>
                    </ul>
                </div>
                <div>
                    <h4>Contact</h4>
                    <ul>
                        <li><a :href="site.phoneHref" data-call-placement="footer">{{ site.phoneDisplay }}</a></li>
                        <li><a :href="site.smsHref">Text us</a></li>
                        <li><a :href="site.mapsHref" target="_blank" rel="noopener">{{ site.address }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer__legal">
                <span>© {{ year }} Quick Tire &amp; Key LLC · {{ site.cityLine }}</span>
                <span>Prices before tax, subject to inspection.</span>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import { site } from '../../../config/site.js';

const year = new Date().getFullYear();
</script>