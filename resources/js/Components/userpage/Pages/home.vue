<template>
    <div id="top">
        <section class="hero">
            <figure class="ph ph--bg is-loaded" aria-hidden="true">
                <img :src="'/assets/img/hero-tread-check.jpg'" alt="" fetchpriority="high">
            </figure>
            <div class="hero__veil" aria-hidden="true"></div>
            <div class="wrap">
                <div>
                    <h1 class="eyebrow hero__h1"><span class="slash"></span>Used tires &amp; flat repair in Southwest Philadelphia</h1>
                    <p class="hero__slogan">
                        <span class="line"><span>your size<span class="slash"></span></span></span>
                        <span class="line"><span>your price<span class="slash"></span></span></span>
                        <span class="line"><span>your time.</span></span>
                    </p>
                    <p class="lead">
                        Call or text. In under 60 seconds we’ll tell you if we have your size, the total price mounted and balanced, and when we can take you.
                    </p>
                    <div class="actions">
                        <a class="btn" :href="site.phoneHref" data-call-placement="hero">
                            <BrandIcon name="telephone" tone="cobalt" /> Call now
                        </a>
                        <a class="btn btn--cream" :href="site.smsLink('Hi, please send me a tire quote.')">
                            <BrandIcon name="sms" tone="cobalt" /> Text us
                        </a>
                        <a class="btn btn--ghost" :href="site.mapsHref" target="_blank" rel="noopener">
                            <BrandIcon name="itineraire" tone="creme" /> Directions
                        </a>
                    </div>
                    <div class="hero__proof">
                        <span><BrandIcon name="controle" tone="creme" /> Every used tire inspected</span>
                        <span><BrandIcon name="prix" tone="creme" /> Price includes mounting</span>
                        <span><BrandIcon name="horloge" tone="creme" /> Out in about 30 min</span>
                    </div>
                </div>

                <div class="hero__media">
                    <div class="hero__ticket" aria-live="polite" @mouseenter="startHeroTicket" @mouseleave="stopHeroTicket">
                        <div class="ticket" style="--cut:24%">
                            <div class="ticket__head">
                                <span>Quote ticket</span>
                                <span class="timer"><BrandIcon name="horloge" tone="creme" style="width:14px;height:14px" /> <span data-timer>0:42</span></span>
                            </div>
                            <div class="ticket__row"><span class="ticket__label">size</span><span class="ticket__val"><span class="flip" data-hero="size" :class="{ 'is-out': heroValuesOut }">{{ heroQuote ? heroQuote.size : form.size || '205/55R16' }}</span></span></div>
                            <div class="ticket__row"><span class="ticket__label">price, mounted</span><span class="ticket__val"><span class="flip" data-hero="price" :class="{ 'is-out': heroValuesOut }">{{ heroQuote ? heroQuote.price : form.size ? priceLabel : '$70' }}</span></span></div>
                            <div class="ticket__row"><span class="ticket__label">today at</span><span class="ticket__val"><span class="flip" data-hero="time" :class="{ 'is-out': heroValuesOut }">{{ heroQuote ? heroQuote.time : '2:30' }}</span></span></div>
                            <div class="ticket__foot"><span>Used · inspected · balanced</span><span>+ tax</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="check" id="check">
            <div class="wrap">
                <div class="check__card reveal is-in">
                    <form class="check__form" @submit.prevent="sendRequest">
                        <p class="eyebrow" style="color:var(--cobalt)"><span class="slash" aria-hidden="true"></span>Express stock check</p>
                        <h2>Do you have my tire size?</h2>
                        <p>Four quick answers. We text you back with stock, total price and a time.</p>

                        <div v-if="!useVehicle" class="field" data-size-field>
                            <label for="size">Tire size</label>
                            <input id="size" v-model.trim="form.size" class="input input--size" name="size" inputmode="text" placeholder="205/55R16" list="sizes" autocomplete="off" maxlength="12" aria-describedby="sizeHint" required>
                            <datalist id="sizes"></datalist>
                            <span id="sizeHint" class="hint">Printed on the side of your tire. Just type the numbers.</span>
                            <button class="toggle-link" type="button" @click="useVehicle = true">Don’t know your size? Enter your car instead</button>
                        </div>
                        <div v-else class="field" data-vehicle-field>
                            <label for="vehicle">Your car</label>
                            <input id="vehicle" v-model.trim="form.vehicle" class="input" name="vehicle" placeholder="e.g. 2014 Honda Civic" autocomplete="off">
                            <button class="toggle-link" type="button" @click="useVehicle = false">I have my tire size</button>
                        </div>

                        <div class="field">
                            <span class="label" id="needLabel">What do you need?</span>
                            <div class="chips" role="radiogroup" aria-labelledby="needLabel">
                                <label v-for="option in services" :key="option.value" class="chip">
                                    <input v-model="form.service" type="radio" name="need" :value="option.value">
                                    <span>{{ option.label }}</span>
                                </label>
                            </div>
                        </div>

                        <div v-if="form.service !== 'flat'" class="field" data-qty-field>
                            <label for="qty">How many tires?</label>
                            <select id="qty" v-model.number="form.quantity" class="input" name="qty">
                                <option value="1">1 tire</option><option value="2">2 tires</option><option value="4">4 tires</option>
                            </select>
                        </div>

                        <div class="field">
                            <span class="label" id="whenTitle">When?</span>
                            <div class="chips" role="radiogroup" aria-labelledby="whenTitle">
                                <label class="chip">
                                    <input v-model="form.when" type="radio" name="when" value="asap" @change="formError = ''">
                                    <span>As soon as possible</span>
                                </label>
                                <label class="chip">
                                    <input v-model="form.when" type="radio" name="when" value="pick" @change="formError = ''">
                                    <span>Pick a day &amp; time</span>
                                </label>
                            </div>
                            <div v-if="form.when === 'pick'" class="picker" data-picker>
                                <div class="cal">
                                    <div class="cal__head">
                                        <button class="cal__nav" type="button" aria-label="Previous month" :disabled="!canGoToPreviousMonth" @click="changeMonth(-1)">&lsaquo;</button>
                                        <b aria-live="polite">{{ monthTitle }}</b>
                                        <button class="cal__nav" type="button" aria-label="Next month" @click="changeMonth(1)">&rsaquo;</button>
                                    </div>
                                    <div class="cal__dow" aria-hidden="true"><span>S</span><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span></div>
                                    <div class="cal__grid" role="grid" aria-label="Choose a day">
                                        <template v-for="(day, index) in calendarDays" :key="day ? day.key : `blank-${index}`">
                                            <button
                                                v-if="day"
                                                class="cal__day"
                                                type="button"
                                                :aria-label="day.date.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' })"
                                                :aria-pressed="selectedDate === day.key"
                                                :class="{ 'is-today': day.key === todayKey, 'is-on': selectedDate === day.key }"
                                                :disabled="!canSelectDate(day.key)"
                                                @click="selectDate(day.key)"
                                            >{{ day.date.getDate() }}</button>
                                            <button v-else class="cal__day" type="button" disabled aria-hidden="true" tabindex="-1"></button>
                                        </template>
                                    </div>
                                </div>
                                <div class="clock">
                                    <div class="clock__read">
                                        <button type="button" :class="{ 'is-on': clockMode === 'h' }" :aria-label="clockMode === 'h' ? 'Set the hour' : 'Select the hour'" @click="clockMode = 'h'">{{ formattedHour }}</button>
                                        <span>:</span>
                                        <button type="button" :class="{ 'is-on': clockMode === 'm' }" :aria-label="clockMode === 'm' ? 'Set the minutes' : 'Select the minutes'" @click="clockMode = 'm'">{{ formattedMinute }}</button>
                                        <span class="clock__ap">{{ clockPeriod }}</span>
                                    </div>
                                    <div class="clock__face">
                                        <span class="clock__hand" :style="clockHandStyle"></span>
                                        <span class="clock__pin"></span>
                                        <button
                                            v-for="(value, index) in clockValues"
                                            :key="value"
                                            class="clock__n"
                                            type="button"
                                            :style="clockNumberStyle(index)"
                                            :class="{ 'is-on': isSelectedClockValue(value) }"
                                            :disabled="!canSelectClockValue(value)"
                                            @click="selectClockValue(value)"
                                        >{{ value }}</button>
                                    </div>
                                    <p class="clock__hint">{{ clockHint }}</p>
                                </div>
                            </div>
                            <p v-if="form.when === 'pick' && appointmentLabel" class="picker__sum" data-picker-sum>
                                Requested: <strong>{{ appointmentLabel }}</strong>
                            </p>
                            <p v-if="formError" class="form-error" role="alert">{{ formError }}</p>
                        </div>

                        <div class="field">
                            <label for="phone">Your phone</label>
                            <input id="phone" v-model.trim="form.phone" class="input" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="(215) 000-0000" required>
                        </div>

                        <button class="btn btn--ink btn--block" type="submit" data-track="stock_check_submit">
                            Send my request <BrandIcon name="fleche" tone="creme" />
                        </button>
                        <p class="form-note">No payment online. Your request opens in your text app; we use your number to reply.</p>
                    </form>

                    <aside class="check__aside">
                        <p class="eyebrow" style="margin:0"><span class="slash" aria-hidden="true"></span>Your ticket, live</p>
                        <div class="ticket" data-live-ticket>
                            <div class="ticket__head"><span>Your request</span><span>{{ serviceLabel }}</span></div>
                            <div class="ticket__row"><span class="ticket__label">size</span><span class="ticket__val">{{ form.size || '—/—R—' }}</span></div>
                            <div class="ticket__row"><span class="ticket__label">price, mounted</span><span class="ticket__val">{{ priceLabel }}</span></div>
                            <div class="ticket__row"><span class="ticket__label">{{ form.when === 'pick' ? 'requested time' : 'time' }}</span><span class="ticket__val">{{ form.when === 'pick' ? (appointmentLabel || 'Choose a day & time') : 'Asap' }}</span></div>
                            <div class="ticket__foot"><span>{{ priceNote }}</span><span>+ tax</span></div>
                        </div>
                        <small>{{ stockMessage }}</small>
                    </aside>
                </div>
            </div>
        </section>

        <section class="section" id="services" style="padding-top:0">
            <div class="wrap">
                <div class="section__head section__head--split">
                    <h2>used tires &amp; flat repair<span class="slash"></span><br>prices up front.</h2>
                    <p>Prices include mounting and balancing where stated; sales tax is additional. We confirm your total before work begins.</p>
                </div>
                <div class="services">
                    <article class="svc svc--hero">
                        <figure class="ph ph--card is-loaded"><img :src="'/assets/img/used-tires-rack.jpg'" alt="Rack of inspected used tires"></figure>
                        <div class="svc__top"><span class="svc__icon"><BrandIcon name="pneu" tone="cobalt" /></span><span class="tag tag--m">Most asked</span></div>
                        <h3>Used tires, inspected</h3>
                        <p>Tread depth, sidewall, and age checked before a tire goes on the rack. Mounted and balanced while you wait.</p>
                        <ul>
                            <li><BrandIcon name="valide" tone="creme" /> No tire sold without inspection</li>
                            <li><BrandIcon name="valide" tone="creme" /> Sedans, compact SUVs, work vans</li>
                        </ul>
                        <div class="price"><span class="price__val">$55<span class="dash">–</span>85</span><span class="price__unit">/ tire, mounted &amp; balanced</span></div>
                    </article>
                    <article class="svc svc--hero" style="background:var(--ink)">
                        <figure class="ph ph--card is-loaded"><img :src="'/assets/img/flat-repair.jpg'" alt="A tire being inspected for a puncture"></figure>
                        <div class="svc__top"><span class="svc__icon"><BrandIcon name="crevaison" tone="cobalt" /></span><span class="tag tag--m">Flat? Call first</span></div>
                        <h3>Flat repair</h3>
                        <p>Nail or screw in the tread? If a repair is safe, we repair. We don't sell you a tire you don't need.</p>
                        <ul>
                            <li><BrandIcon name="valide" tone="creme" /> Inspection before any repair</li>
                            <li><BrandIcon name="valide" tone="creme" /> Usually done in 20–30 min</li>
                        </ul>
                        <div class="price"><span class="price__val">$25<span class="dash">–</span>40</span><span class="price__unit">per repair</span></div>
                    </article>
                    <article class="svc">
                        <div class="svc__top"><span class="svc__icon"><BrandIcon name="calendrier" tone="cobalt" /></span><span class="tag">Next day</span></div>
                        <h3>New tires</h3>
                        <p>We check availability and confirm the earliest delivery date before you decide.</p>
                        <div class="price"><span class="price__val">$105–180</span><span class="price__unit">/ tire</span></div>
                    </article>
                    <article class="svc">
                        <div class="svc__top"><span class="svc__icon"><BrandIcon name="equilibrage" tone="cobalt" /></span><span class="tag">Book a slot</span></div>
                        <h3>Mount &amp; balance</h3>
                        <p>Bought your tires somewhere else? Bring them, we mount and balance.</p>
                        <div class="price"><span class="price__val">$25–40</span><span class="price__unit">/ wheel</span></div>
                    </article>
                    <article class="svc">
                        <div class="svc__top"><span class="svc__icon"><BrandIcon name="deplacement" tone="cobalt" /></span><span class="tag">Set time slots</span></div>
                        <h3>We come to you</h3>
                        <p>Can't drive on it? We put on your spare or a matching wheel, at a booked time.</p>
                        <div class="price"><span class="price__val">$75–110</span><span class="price__unit">per visit</span></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section--cobalt" id="read-size">
            <div class="wrap">
                <div class="decoder">
                    <div class="reveal is-in">
                        <h2 class="eyebrow"><span class="slash" aria-hidden="true"></span>How to read your tire size</h2>
                        <div class="code" role="tablist" aria-label="Parts of a tire size">
                            <template v-for="part in sizeParts" :key="part.key">
                                <button type="button" role="tab" :aria-selected="activePart === part.key" :class="{ 'is-on': activePart === part.key }" @mouseenter="activePart = part.key" @focus="activePart = part.key" @click="activePart = part.key">{{ part.code }}</button>
                                <span v-if="part.key === 'width'" class="slash" aria-hidden="true"></span>
                            </template>
                        </div>
                    </div>
                    <div class="decode-panel reveal is-in" aria-live="polite">
                        <p class="k">{{ currentPart.title }}</p>
                        <h3>{{ currentPart.heading }}</h3>
                        <p>{{ currentPart.description }}</p>
                        <div class="decode-tip">
                            <BrandIcon name="photo" tone="creme" />
                            <span>Can't read it? <a :href="site.smsLink('Hi, here is a photo of my tire. Can you tell me the size and price?')"><strong>Text us a photo</strong></a> of the side of your tire. We'll read it for you.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="wrap">
                <div class="section__head section__head--split">
                    <h2>your tire quote<span class="slash"></span><br>in one minute.</h2>
                    <p>No guessing, no surprise at the register. You know before you leave home.</p>
                </div>
                <div class="steps">
                    <div class="step"><div class="step__n">1<span class="slash"></span></div><h3>Call or text your size</h3><p>Or your car model, or a photo of the tire. Whatever's easiest for you.</p></div>
                    <div class="step"><div class="step__n">2<span class="slash"></span></div><h3>Get size, price, time</h3><p>In under 60 seconds: in stock or not, total price on the car, and the hour we take you.</p></div>
                    <div class="step"><div class="step__n">3<span class="slash"></span></div><h3>Drive in, drive out</h3><p>Most jobs take 20 to 35 minutes. The hour we give is the hour we keep, or we call you.</p></div>
                </div>
            </div>
        </section>

        <section class="section section--tight">
            <div class="wrap">
                <div class="gallery">
                    <div class="gallery__item"><figure class="ph is-loaded"><img :src="'/assets/img/mount-balance.jpg'" alt="Wheel on a balancing machine"></figure><p><span class="slash"></span>Mounted &amp; balanced while you wait</p></div>
                    <div class="gallery__item"><figure class="ph is-loaded"><img :src="'/assets/img/team-at-work.jpg'" alt="Mechanic helping a customer at the counter"></figure><p><span class="slash"></span>Straight answers at the counter</p></div>
                    <div class="gallery__item"><figure class="ph is-loaded"><img :src="'/assets/img/woodland-ave.jpg'" alt="A street in Southwest Philadelphia"></figure><p><span class="slash"></span>Right here in Southwest Philly</p></div>
                </div>
            </div>
        </section>

        <section class="section section--cream2">
            <div class="wrap">
                <div class="section__head reveal is-in"><h2>how our tire shop works.</h2></div>
                <div class="values">
                    <div class="value reveal is-in">
                        <span class="value__i"><BrandIcon name="prix" tone="cobalt" /></span>
                        <div><h3>Total price first</h3><p>The full price is said out loud before anyone touches your car.</p></div>
                    </div>
                    <div class="value reveal is-in">
                        <span class="value__i"><BrandIcon name="horloge" tone="cobalt" /></span>
                        <div><h3>On time, or we call</h3><p>The time we give is kept. If something changes, you hear it from us first.</p></div>
                    </div>
                    <div class="value reveal is-in">
                        <span class="value__i"><BrandIcon name="controle" tone="cobalt" /></span>
                        <div><h3>Every used tire checked</h3><p>No used tire leaves the shop without an inspection. Period.</p></div>
                    </div>
                    <div class="value reveal is-in">
                        <span class="value__i"><BrandIcon name="conversation" tone="cobalt" /></span>
                        <div><h3>Straight talk</h3><p>If a repair is enough, we repair. We talk like neighbors, not salesmen.</p></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section--ink" id="mobile">
            <div class="wrap">
                <div class="mobile">
                    <div class="reveal is-in">
                        <figure class="ph ph--mobile is-loaded" style="--ar:16/10"><img :src="'/assets/img/mobile-spare.jpg'" alt="Putting a spare wheel on a car parked on a residential street" loading="lazy" decoding="async"></figure>
                        <p class="eyebrow"><span class="slash" aria-hidden="true"></span>Spare &amp; wheel install</p>
                        <h2>mobile tire service.<br>we come to you.</h2>
                        <p class="lead" style="margin-top:1.2rem;opacity:.85">We put on your spare or a matching wheel where your car is parked. Fixed time slots, so the shop keeps running and you know exactly when we arrive.</p>
                        <div class="price" style="color:var(--cream)"><span class="price__val">$75–110</span><span class="price__unit">per visit, Southwest Philly</span></div>
                        <p style="opacity:.7;font-size:.9rem;margin-top:1rem">Booked slots only, not a 24/7 emergency service.</p>
                    </div>
                    <div class="slotbox reveal is-in">
                        <p class="eyebrow" style="margin-bottom:.8rem">Pick a day</p>
                        <div class="days" role="listbox" aria-label="Day">
                            <button
                                v-for="day in mobileDays"
                                :key="day.key"
                                class="day"
                                type="button"
                                role="option"
                                :aria-selected="selectedMobileDay === day.key"
                                :aria-label="day.label"
                                :class="{ 'is-on': selectedMobileDay === day.key }"
                                :disabled="!day.available"
                                @click="selectMobileDay(day.key)"
                            ><b>{{ day.date }}</b><small :class="{ 'day__today': day.key === todayKey }">{{ day.weekday }}</small></button>
                        </div>
                        <p class="eyebrow" style="margin-bottom:.8rem">Pick a slot</p>
                        <div v-if="selectedMobileDay" class="slots">
                            <button
                                v-for="slot in mobileSlots"
                                :key="slot"
                                class="slot"
                                type="button"
                                :class="{ 'is-on': selectedMobileSlot === slot }"
                                :aria-pressed="selectedMobileSlot === slot"
                                :disabled="isMobileSlotPast(selectedMobileDay, slot)"
                                @click="selectMobileSlot(slot)"
                            >{{ slot }}</button>
                        </div>
                        <p class="slot-summary" aria-live="polite">
                            <template v-if="mobileSlotSummary"><strong>{{ mobileSlotSummary }}</strong></template>
                            <template v-else>{{ mobileSlotMessage }}</template>
                        </p>
                        <a class="btn btn--block" :href="mobileBookingHref || undefined" :aria-disabled="!mobileBookingHref" data-track="mobile_slot_book">
                            <BrandIcon name="sms" tone="creme" /> Book this slot by text
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <KeysPage />

        <section class="section section--cream2" id="faq">
            <div class="wrap">
                <div class="section__head reveal is-in"><h2>tire questions, answered.</h2></div>
                <div class="faq reveal is-in">
                    <details><summary>Is the price you give me the final price?</summary><div><p>Yes. The price we give is for the tire mounted and balanced on your car. Only sales tax is added. If something changes after inspection, we tell you before doing any work.</p></div></details>
                    <details><summary>Are used tires safe?</summary><div><p>Every used tire is inspected before it's sold: tread depth, sidewall damage, age and repairs. If it doesn't pass, it doesn't go on a car.</p></div></details>
                    <details><summary>Do I need an appointment?</summary><div><p>Walk-ins are welcome during opening hours. A quick call or text gets you a time so you don't wait. Mount &amp; balance of your own tires and mobile visits are booked on a slot.</p></div></details>
                    <details><summary>Can my flat be repaired?</summary><div><p>Most nails and screws in the tread can be repaired. Damage on the sidewall or a tire driven flat can't be safely fixed. We'll show you and tell you straight.</p></div></details>
                    <details><summary>You don't have my size?</summary><div><p>We can order most common new tires for the next day. We also note every size people ask for, so we stock what our neighbors drive.</p></div></details>
                    <details><summary>Do you come out at night for emergencies?</summary><div><p>No. Our mobile service runs on set time slots during the day. For a car lockout or lost keys away from the shop, call us and we'll put you in touch with our partner locksmiths.</p></div></details>
                </div>
            </div>
        </section>

        <section class="section section--cobalt" id="visit">
            <div class="wrap">
                <div class="section__head section__head--split reveal is-in">
                    <h2>our tire shop<span class="slash" aria-hidden="true"></span><br>on woodland ave.</h2>
                    <p>In the heart of Southwest Philadelphia. Easy to reach from Kingsessing, Cobbs Creek, Elmwood and Paschall.</p>
                </div>
                <div class="visit">
                    <div class="visit__card reveal is-in">
                        <address class="nap">
                            <b>Quick Tire &amp; Key</b>
                            <span data-nap="street">{{ site.address }}</span><br>
                            <span data-nap="cityline">{{ site.cityLine }}</span><br>
                            <a :href="site.phoneHref" data-call-placement="visit" data-track="call_visit" style="font-weight:600"><span data-nap="phone">{{ site.phoneDisplay }}</span></a>
                        </address>
                        <p class="status" :class="{ 'is-open': isShopOpen }" data-status style="font-weight:600">
                            <span class="status__dot"></span><span data-status-text>{{ shopStatus }}</span>
                        </p>
                        <table class="hours" data-hours aria-label="Opening hours">
                            <tbody>
                                <tr v-for="day in openingHours" :key="day.name" :class="{ 'is-today': day.name === shopWeekday }">
                                    <td>{{ day.name }}</td><td>{{ day.hours }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="actions">
                            <a class="btn btn--ink" :href="site.mapsHref" data-maps data-track="directions_visit" target="_blank" rel="noopener"><BrandIcon name="itineraire" tone="creme" /> Get directions</a>
                            <a class="btn btn--ghost-ink" :href="site.phoneHref" data-call-placement="visit-card" data-track="call_visit2"><BrandIcon name="telephone" /> Call</a>
                        </div>
                    </div>
                    <div class="map reveal is-in" data-map>
                        <iframe v-if="mapLoaded" :src="mapEmbedHref" title="Map to Quick Tire &amp; Key" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        <div v-else class="map__load">
                            <figure class="ph ph--fill is-loaded" data-ph="images/shop-front.jpg · shop front, 16:10">
                                <img :src="'/assets/img/shop-front.jpg'" alt="The Quick Tire &amp; Key shop front on Woodland Ave" loading="lazy" decoding="async">
                            </figure>
                            <div>
                                <BrandIcon name="itineraire" tone="creme" style="width:44px;height:44px;margin:0 auto 1rem" />
                                <button class="btn btn--cream" type="button" @click="mapLoaded = true">Show the map</button>
                                <p style="margin-top:.8rem;font-size:.85rem;opacity:.75">Loads Google Maps</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { computed, onUnmounted, reactive, ref } from 'vue';
import { site } from '../../../config/site.js';
import BrandIcon from '../Layouts/BrandIcon.vue';
import { useShopStatus } from '../useShopStatus.js';
import KeysPage from './keys.vue';

const openingHours = [
    { name: 'Sunday', hours: 'Closed' },
    { name: 'Monday', hours: '8:00 AM–5:00 PM' },
    { name: 'Tuesday', hours: '8:00 AM–5:00 PM' },
    { name: 'Wednesday', hours: '8:00 AM–5:00 PM' },
    { name: 'Thursday', hours: '8:00 AM–5:00 PM' },
    { name: 'Friday', hours: '8:00 AM–5:00 PM' },
    { name: 'Saturday', hours: '8:00 AM–5:00 PM' },
];

const services = [
    { value: 'used', label: 'Used tire' },
    { value: 'flat', label: 'Flat repair' },
    { value: 'new', label: 'New tire (next day)' },
    { value: 'mount', label: 'Mount my tire' },
];

const rates = {
    used: [55, 85],
    flat: [25, 40],
    new: [105, 180],
    mount: [25, 40],
};

const heroQuotes = [
    { size: '205/55R16', price: '$70', time: '2:30' },
    { size: '225/65R17', price: '$80', time: '11:00' },
    { size: '195/65R15', price: '$60', time: '4:15' },
    { size: '235/60R18', price: '$85', time: '9:45' },
];
const commonSizes = ['205/55R16', '225/65R17', '195/65R15', '235/60R18'];

const form = reactive({
    size: '',
    vehicle: '',
    service: 'used',
    quantity: 1,
    when: 'asap',
    phone: '',
});
const useVehicle = ref(false);
const activePart = ref('width');
const formError = ref('');
const heroQuoteIndex = ref(-1);
const heroValuesOut = ref(false);
const heroQuote = computed(() => heroQuoteIndex.value < 0 ? null : heroQuotes[heroQuoteIndex.value]);
const now = new Date();
const { shopWeekday, isShopOpen, shopStatus } = useShopStatus();
const todayKey = dateKey(now);
const visibleMonth = ref(new Date(now.getFullYear(), now.getMonth(), 1));
const selectedDate = ref(todayKey);
const initialAvailableMinute = firstAvailableMinute(todayKey);
const selectedHour = ref(initialAvailableMinute === null ? 8 : Math.floor(initialAvailableMinute / 60));
const selectedMinute = ref(initialAvailableMinute === null ? 0 : initialAvailableMinute % 60);
const clockMode = ref('h');
const mobileSlots = ['9:00 AM', '12:30 PM', '4:00 PM'];
const selectedMobileDay = ref(now.getDay() === 0 ? '' : todayKey);
const selectedMobileSlot = ref('');
const mapLoaded = ref(false);
const mapEmbedHref = `https://maps.google.com/maps?q=${encodeURIComponent(`${site.address}, ${site.cityLine}`)}&output=embed`;
let heroQuoteInterval;
let heroFlipTimeout;
const mobileDays = computed(() => {
    const days = [];
    const date = new Date(now.getFullYear(), now.getMonth(), now.getDate());

    while (days.length < 7) {
        const key = dateKey(date);
        const isToday = key === todayKey;

        if (isToday || date.getDay() !== 0) {
            days.push({
                key,
                date: date.getDate(),
                weekday: isToday ? 'Today' : date.toLocaleDateString('en-US', { weekday: 'short' }),
                label: date.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' }),
                available: date.getDay() !== 0,
            });
        }

        date.setDate(date.getDate() + 1);
    }

    return days;
});

const serviceLabel = computed(() => services.find(({ value }) => value === form.service)?.label ?? 'Used tire');
const priceLabel = computed(() => {
    const [minimum, maximum] = rates[form.service];
    return `$${minimum}–$${maximum}`;
});
const priceNote = computed(() => form.service === 'flat'
    ? 'Range per repair. Exact price confirmed by text.'
    : 'Range per tire. Exact total confirmed by text.');
const monthTitle = computed(() => visibleMonth.value.toLocaleDateString('en-US', {
    month: 'long',
    year: 'numeric',
}));
const canGoToPreviousMonth = computed(() => visibleMonth.value > new Date(now.getFullYear(), now.getMonth(), 1));
const calendarDays = computed(() => {
    const year = visibleMonth.value.getFullYear();
    const month = visibleMonth.value.getMonth();
    const firstWeekday = new Date(year, month, 1).getDay();
    const dayCount = new Date(year, month + 1, 0).getDate();
    const cellCount = Math.ceil((firstWeekday + dayCount) / 7) * 7;

    return Array.from({ length: cellCount }, (_, index) => {
        if (index < firstWeekday || index >= firstWeekday + dayCount) {
            return null;
        }

        const date = new Date(year, month, index - firstWeekday + 1);

        return { date, key: dateKey(date) };
    });
});
const clockValues = computed(() => clockMode.value === 'h'
    ? Array.from({ length: 12 }, (_, index) => index === 0 ? 12 : index)
    : Array.from({ length: 12 }, (_, index) => index * 5));
const formattedHour = computed(() => String(selectedHour.value % 12 || 12).padStart(2, '0'));
const formattedMinute = computed(() => String(selectedMinute.value).padStart(2, '0'));
const clockPeriod = computed(() => selectedHour.value >= 12 ? 'PM' : 'AM');
const clockHint = computed(() => selectedDate.value && firstAvailableMinute(selectedDate.value) === null
    ? 'No time slots remain for this day. Choose another day.'
    : clockMode.value === 'h'
        ? 'Choose a business hour (8 AM–4:30 PM).'
        : 'Choose minutes in 5-minute increments.');
const clockHandStyle = computed(() => {
    const angle = clockMode.value === 'h'
        ? (selectedHour.value % 12) * 30
        : selectedMinute.value * 6;

    return { transform: `rotate(${angle}deg)` };
});
const appointmentLabel = computed(() => {
    if (!selectedDate.value || !isMinuteAvailable(selectedMinute.value)) {
        return '';
    }

    const [year, month, day] = selectedDate.value.split('-').map(Number);
    const date = new Date(year, month - 1, day);

    return `${date.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' })} at ${formattedHour.value}:${formattedMinute.value} ${clockPeriod.value}`;
});
const stockMessage = computed(() => {
    if (useVehicle.value) {
        return form.vehicle
            ? 'We’ll find the right size for your car and text you back.'
            : 'Enter your car to get a tire-size recommendation.';
    }

    if (!form.size) {
        return "Type your size to see if it's one we usually carry.";
    }

    if (form.service === 'flat') {
        return 'Bring it in: we inspect first and only repair it if it’s safe.';
    }

    if (form.service === 'mount') {
        return `Bring your ${form.size} tires; we mount and balance them on a booked slot.`;
    }

    if (form.service === 'new') {
        return `We’ll check availability for ${form.size} and confirm the earliest delivery date.`;
    }

    const normalizedSize = form.size.toUpperCase().replace(/\s/g, '');

    return commonSizes.includes(normalizedSize)
        ? `${form.size} is one of our most common sizes. Send the request and we’ll confirm stock.`
        : `${form.size} isn’t a size we always keep. Send it anyway: we’ll check stock or order new.`;
});
const mobileSlotSummary = computed(() => {
    const day = mobileDays.value.find(({ key }) => key === selectedMobileDay.value);

    return day && selectedMobileSlot.value && !isMobileSlotPast(day.key, selectedMobileSlot.value)
        ? `${day.label}, ${selectedMobileSlot.value}. We’ll confirm the address and your wheel by text.`
        : '';
});
const mobileSlotMessage = computed(() => {
    const day = mobileDays.value.find(({ key }) => key === selectedMobileDay.value);

    if (!day) {
        return 'Choose a day to see time slots.';
    }

    if (!day.available) {
        return 'Mobile service is not available on Sunday. Choose another day.';
    }

    if (mobileSlots.every((slot) => isMobileSlotPast(day.key, slot))) {
        return 'No more slots today. Choose another day.';
    }

    return 'Choose a slot to book by text.';
});
const mobileBookingHref = computed(() => {
    if (!selectedMobileDay.value
        || !selectedMobileSlot.value
        || isMobileSlotPast(selectedMobileDay.value, selectedMobileSlot.value)) {
        return '';
    }

    const day = mobileDays.value.find(({ key }) => key === selectedMobileDay.value);

    if (!day) {
        return '';
    }

    return site.smsLink(`Hi, I'd like to request a mobile tire visit on ${day.label} at ${selectedMobileSlot.value}. Please confirm availability. My location is: `);
});
const requestHref = computed(() => {
    const size = useVehicle.value ? form.vehicle || 'vehicle details to follow' : form.size || 'size to follow';
    const quantity = form.service === 'flat' ? 1 : form.quantity;
    const timing = form.when === 'pick'
        ? `Preferred day and time: ${appointmentLabel.value || 'to be selected'}`
        : 'Timing: as soon as possible';
    const body = `Hi, I’d like a quote for ${serviceLabel.value}. Tire/car: ${size}. Quantity: ${quantity}. ${timing}. My phone: ${form.phone}.`;

    return site.smsLink(body);
});

const sizeParts = [
    { key: 'width', code: '205', title: 'Width', heading: '205 mm wide', description: 'The width of the tire, wall to wall, in millimeters.' },
    { key: 'ratio', code: '55', title: 'Aspect ratio', heading: '55% of the width', description: 'The sidewall height as a percentage of the tire width.' },
    { key: 'type', code: 'R', title: 'Construction', heading: 'Radial tire', description: 'The R means radial construction, used on most passenger cars.' },
    { key: 'rim', code: '16', title: 'Wheel diameter', heading: '16-inch wheel', description: 'The wheel diameter this tire fits, measured in inches.' },
];
const currentPart = computed(() => sizeParts.find(({ key }) => key === activePart.value));

function dateKey(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
}

function selectMobileDay(day) {
    const availableDay = mobileDays.value.find(({ key }) => key === day);

    if (!availableDay || !availableDay.available) {
        return;
    }

    selectedMobileDay.value = day;
    selectedMobileSlot.value = '';
}

function selectMobileSlot(slot) {
    if (!selectedMobileDay.value || isMobileSlotPast(selectedMobileDay.value, slot)) {
        return;
    }

    selectedMobileSlot.value = slot;
}

function isMobileSlotPast(day, slot) {
    if (day !== dateKey(new Date())) {
        return false;
    }

    const [time, period] = slot.split(' ');
    const [hour, minute] = time.split(':').map(Number);
    const hour24 = (hour % 12) + (period === 'PM' ? 12 : 0);
    const slotMinutes = hour24 * 60 + minute;
    const currentTime = new Date();
    const currentMinutes = currentTime.getHours() * 60 + currentTime.getMinutes();

    return slotMinutes <= currentMinutes;
}

function firstAvailableMinute(date) {
    const openingTime = 8 * 60;
    const closingTime = 16 * 60 + 30;
    const [year, month, day] = date.split('-').map(Number);
    const weekday = new Date(year, month - 1, day).getDay();

    if (weekday === 0 || date < todayKey) {
        return null;
    }

    if (date === dateKey(new Date())) {
        const currentTime = new Date();
        const currentMinutes = currentTime.getHours() * 60 + currentTime.getMinutes();
        const nextSlot = Math.ceil((currentMinutes + 1) / 5) * 5;
        const firstSlot = Math.max(openingTime, nextSlot);

        return firstSlot <= closingTime ? firstSlot : null;
    }

    return openingTime;
}

function canSelectDate(date) {
    const [year, month, day] = date.split('-').map(Number);
    const weekday = new Date(year, month - 1, day).getDay();

    return weekday !== 0 && date >= todayKey;
}

function selectDate(date) {
    if (!canSelectDate(date)) {
        return;
    }

    selectedDate.value = date;
    const firstMinute = firstAvailableMinute(date);
    selectedHour.value = firstMinute === null ? 8 : Math.floor(firstMinute / 60);
    selectedMinute.value = firstMinute === null ? 0 : firstMinute % 60;
    clockMode.value = 'h';
    formError.value = '';
}

function changeMonth(offset) {
    const nextMonth = new Date(
        visibleMonth.value.getFullYear(),
        visibleMonth.value.getMonth() + offset,
        1,
    );
    const firstMonth = new Date(now.getFullYear(), now.getMonth(), 1);

    if (nextMonth < firstMonth) {
        return;
    }

    visibleMonth.value = nextMonth;
}

function hourFromClockLabel(hour) {
    if (hour === 12) {
        return 12;
    }

    return hour <= 4 ? hour + 12 : hour;
}

function isHourAvailable(hour) {
    const earliestMinute = selectedDate.value
        ? firstAvailableMinute(selectedDate.value)
        : 8 * 60;

    if (earliestMinute === null) {
        return false;
    }

    const firstMinuteForHour = Math.max(0, Math.ceil((earliestMinute - hour * 60) / 5) * 5);

    return hour >= 8
        && hour <= 16
        && firstMinuteForHour < 60
        && hour * 60 + firstMinuteForHour <= 16 * 60 + 30;
}

function isMinuteAvailable(minute) {
    const totalMinutes = selectedHour.value * 60 + minute;
    const earliestMinute = selectedDate.value
        ? firstAvailableMinute(selectedDate.value)
        : 8 * 60;

    return earliestMinute !== null
        && totalMinutes >= earliestMinute
        && totalMinutes <= 16 * 60 + 30;
}

function canSelectClockValue(value) {
    return clockMode.value === 'h'
        ? isHourAvailable(hourFromClockLabel(value))
        : isMinuteAvailable(value);
}

function isSelectedClockValue(value) {
    return clockMode.value === 'h'
        ? selectedHour.value === hourFromClockLabel(value)
        : selectedMinute.value === value;
}

function selectClockValue(value) {
    if (!canSelectClockValue(value)) {
        return;
    }

    if (clockMode.value === 'h') {
        selectedHour.value = hourFromClockLabel(value);

        if (!isMinuteAvailable(selectedMinute.value)) {
            const earliestMinute = selectedDate.value
                ? firstAvailableMinute(selectedDate.value)
                : 8 * 60;
            selectedMinute.value = Math.max(
                0,
                Math.ceil((earliestMinute - selectedHour.value * 60) / 5) * 5,
            );
        }

        clockMode.value = 'm';
        return;
    }

    selectedMinute.value = value;
    formError.value = '';
}

function clockNumberStyle(index) {
    const angle = (index * 30 - 90) * (Math.PI / 180);
    const radius = 39;

    return {
        left: `${50 + Math.cos(angle) * radius}%`,
        top: `${50 + Math.sin(angle) * radius}%`,
    };
}

function sendRequest() {
    if (useVehicle.value && !form.vehicle) {
        formError.value = 'Enter your car, or switch back and type your tire size.';
        return;
    }

    if (!useVehicle.value && !/^\d{3}\/\d{2}R\d{2}$/i.test(form.size)) {
        formError.value = 'Please type a full size like 205/55R16, or enter your car instead.';
        return;
    }

    if (form.phone.replace(/\D/g, '').length !== 10) {
        formError.value = 'Enter a 10-digit phone number.';
        return;
    }

    if (form.when === 'pick' && (!appointmentLabel.value || !isMinuteAvailable(selectedMinute.value))) {
        formError.value = 'Choose an available day and time, or select “As soon as possible”.';
        return;
    }

    window.location.href = requestHref.value;
}

function startHeroTicket() {
    stopHeroTicket();
    advanceHeroTicket();
    heroQuoteInterval = window.setInterval(advanceHeroTicket, 1800);
}

function advanceHeroTicket() {
    heroValuesOut.value = true;
    heroFlipTimeout = window.setTimeout(() => {
        heroQuoteIndex.value = heroQuoteIndex.value < 0
            ? 1
            : (heroQuoteIndex.value + 1) % heroQuotes.length;
        heroValuesOut.value = false;
    }, 350);
}

function stopHeroTicket() {
    window.clearInterval(heroQuoteInterval);
    window.clearTimeout(heroFlipTimeout);
    heroQuoteInterval = undefined;
    heroFlipTimeout = undefined;
    heroValuesOut.value = false;
    heroQuoteIndex.value = -1;
}

onUnmounted(() => {
    stopHeroTicket();
});
</script>