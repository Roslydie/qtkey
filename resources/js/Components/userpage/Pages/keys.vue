<template>
    <div>
        <section class="section" id="keys">
            <div class="wrap">
                <div class="keys">
                    <div class="reveal is-in">
                        <p class="eyebrow" style="color:var(--cobalt)"><span class="slash" aria-hidden="true"></span>While you wait</p>
                        <h2>car keys &amp; fobs,<br>done at the counter.</h2>
                        <p class="lead" style="margin:1.2rem 0 1.6rem;color:var(--ink-60)">Your tire takes 20 to 35 minutes. That's enough time to fix the key fob that's been acting up.</p>
                        <div class="keys__list">
                            <div class="krow"><span class="krow__l"><BrandIcon name="telecommande" /> Fob battery or new shell</span><b>$15–45</b></div>
                            <div class="krow"><span class="krow__l"><BrandIcon name="cle" /> Transponder or smart key copy</span><b>$85–220</b></div>
                        </div>
                        <p style="margin-top:1.2rem"><RouterLink to="/keys" style="font-weight:600;color:var(--cobalt)">See all key services →</RouterLink></p>
                    </div>
                    <div class="reveal is-in">
                        <figure class="ph ph--keys is-loaded" style="--ar:4/3" data-ph="images/keys-counter.jpg · keys, 4:3">
                            <img :src="'/assets/img/keys-counter.jpg'" alt="A car key fob being opened on the shop counter for a new battery" loading="lazy" decoding="async">
                        </figure>
                        <div class="ticket offer">
                            <div class="ticket__head"><span>Shop customer offer</span><span>keys</span></div>
                            <p class="big">−$20</p>
                            <p>on a key copy made during your tire job.</p>
                            <div class="ticket__foot"><span>Valid only while we work on your tire</span><span>ask at the counter</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        
    </div>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import BrandIcon from '../Layouts/BrandIcon.vue';
</script>