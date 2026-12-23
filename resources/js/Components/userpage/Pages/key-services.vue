<template>
    <div>
        <section class="qr-hero">
            <div class="wrap">
                <p class="eyebrow"><span class="slash" aria-hidden="true"></span>At our Southwest Philadelphia shop</p>
                <h1>car keys &amp; fobs<span class="slash" aria-hidden="true"></span><br>while you wait.</h1>
                <p class="lead" style="opacity:.9">Your tire takes 20 to 35 minutes. Hand us your key at the counter, we take care of it in the same time.</p>
                <figure class="ph ph--keyshero is-loaded" style="--ar:4/3">
                    <img
                        :src="'/assets/img/keys-counter.jpg'"
                        alt="A car key fob being opened on the shop counter for a new battery"
                        loading="eager"
                        decoding="async"
                    >
                </figure>
                <div class="ticket" style="--cut:30%">
                    <div class="ticket__head"><span>Shop customer offer</span><span>while you wait</span></div>
                    <p style="font-weight:900;font-variation-settings:'wdth' 125;font-size:clamp(3.4rem,14vw,5rem);line-height:.95;margin:.5rem 0">&minus;$20</p>
                    <p style="margin:0;font-weight:500">on a key copy, while we work on your tire.</p>
                    <div class="ticket__foot"><span>Not valid after your tire job</span><span>ask at the counter</span></div>
                </div>
            </div>
        </section>

        <section class="section" style="padding-top:56px">
            <div class="wrap">
                <div class="section__head">
                    <h2>key copies &amp; fob repair<br>on the spot.</h2>
                </div>
                <div class="keys__list" style="max-width:760px">
                    <div class="krow">
                        <span class="krow__l">
                            <BrandIcon name="telecommande" />
                            <span><strong>Key fob battery</strong><br><small style="color:var(--ink-60)">Remote not working from far away</small></span>
                        </span>
                        <b>$15–45</b>
                    </div>
                    <div class="krow">
                        <span class="krow__l">
                            <BrandIcon name="telecommande" />
                            <span><strong>New fob shell</strong><br><small style="color:var(--ink-60)">Cracked case, worn buttons, broken ring</small></span>
                        </span>
                        <b>$15–45</b>
                    </div>
                    <div class="krow">
                        <span class="krow__l">
                            <BrandIcon name="cle" />
                            <span><strong>Transponder key copy</strong><br><small style="color:var(--ink-60)">A spare that starts the car</small></span>
                        </span>
                        <b>$85–220</b>
                    </div>
                    <div class="krow">
                        <span class="krow__l">
                            <BrandIcon name="cle" />
                            <span><strong>Smart key copy</strong><br><small style="color:var(--ink-60)">Push-to-start, programmed here</small></span>
                        </span>
                        <b>$85–220</b>
                    </div>
                </div>
                <p style="margin-top:1.5rem;color:var(--ink-60);max-width:60ch">Price depends on your car. We tell you the exact price before we start, like for your tires. Lost all your keys, or car stuck somewhere else? Ask us: our partner locksmiths come to you.</p>
                <div class="actions" style="margin-top:1.5rem">
                    <a
                        class="btn btn--ink"
                        :href="site.smsLink(smsMessage)"
                    >
                        <BrandIcon name="sms" tone="creme" /> Ask by text
                    </a>
                    <a class="btn btn--ghost-ink" :href="site.phoneHref" data-call-placement="keys-service-page">
                        <BrandIcon name="telephone" /> Call
                    </a>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { site } from '../../../config/site.js';
import BrandIcon from '../Layouts/BrandIcon.vue';

const smsMessage = "Hi, I'm at the shop for a tire. Can you check a key copy for my car? Car: ____";
</script>
