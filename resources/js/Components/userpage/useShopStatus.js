import { computed, onMounted, onUnmounted, ref } from 'vue';

export function useShopStatus() {
    const now = ref(new Date());
    let interval;

    const shopClock = computed(() => {
        const parts = new Intl.DateTimeFormat('en-US', {
            timeZone: 'America/New_York',
            weekday: 'long',
            hour: '2-digit',
            minute: '2-digit',
            hourCycle: 'h23',
        }).formatToParts(now.value);
        const values = Object.fromEntries(parts.map(({ type, value }) => [type, value]));

        return {
            weekday: values.weekday,
            minutes: Number(values.hour) * 60 + Number(values.minute),
        };
    });
    const shopWeekday = computed(() => shopClock.value.weekday);
    const isShopOpen = computed(() => shopWeekday.value !== 'Sunday'
        && shopClock.value.minutes >= 8 * 60
        && shopClock.value.minutes < 17 * 60);
    const shopStatus = computed(() => {
        const { weekday, minutes } = shopClock.value;

        if (isShopOpen.value) {
            return minutes >= 16 * 60 + 30
                ? 'Closing soon · 5:00 PM'
                : 'Open now · until 5:00 PM';
        }

        if (weekday !== 'Sunday' && minutes < 8 * 60) {
            return 'Closed · opens today 8:00 AM';
        }

        if (weekday === 'Saturday') {
            return 'Closed · opens Mon 8:00 AM';
        }

        if (weekday === 'Sunday') {
            return 'Closed · opens tomorrow 8:00 AM';
        }

        return 'Closed · opens tomorrow 8:00 AM';
    });

    onMounted(() => {
        interval = window.setInterval(() => {
            now.value = new Date();
        }, 60_000);
    });

    onUnmounted(() => {
        window.clearInterval(interval);
    });

    return { shopWeekday, isShopOpen, shopStatus };
}
