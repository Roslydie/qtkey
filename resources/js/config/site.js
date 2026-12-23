const phone = '+12159890101';
const smsHref = `sms:${phone}`;

export const site = {
    phoneDisplay: '(215) 989-0101',
    phoneHref: `tel:${phone}`,
    smsHref,
    smsLink: (message = '') => `${smsHref}?body=${encodeURIComponent(message)}`,
    address: '5803 Woodland Ave',
    area: 'Southwest Philadelphia',
    cityLine: 'Philadelphia, PA 19143',
    mapsHref: 'https://maps.google.com/?q=5803+Woodland+Ave+Philadelphia+PA+19143',
};
