import './bootstrap';
import { createApp } from 'vue';
import router from './Components/routers/index.js';
import App from './Components/App.vue';

const app = createApp(App);

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const callLink = event.target.closest('a[href^="tel:"]');
    if (!callLink) {
        return;
    }

    const placement = callLink.dataset.callPlacement;
    if (!placement) {
        console.error('Call link is missing its data-call-placement value.', callLink);
        return;
    }

    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: 'click_call', placement });
});

app.directive('reveal', {
    mounted(element) {
        if (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        if (!('IntersectionObserver' in window)) {
            return;
        }

        element.classList.add('reveal-pending');
        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) {
                return;
            }

            element.classList.add('is-revealed');
            observer.unobserve(element);
        }, { rootMargin: '0px 0px -5% 0px' });

        observer.observe(element);
        element.__revealObserver = observer;
    },
    unmounted(element) {
        element.__revealObserver?.disconnect();
    },
});

app.use(router).mount('#app');