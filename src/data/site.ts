// Dati condivisi. Gli ID vanno confermati prima del lancio.
export const site = {
  name: 'Vocal Coaching Project di Stefano Volpe',
  url: 'https://vocalcoachingproject.net',
  gtm: 'GTM-TW48TQ38',
  // Form HubSpot HOME_MainForm_V2_25112026, con il flusso delle 5 email.
  // Il form della home attuale (HOME_MainForm_20092026) resta intatto per il sito vecchio.
  hubspot: { portalId: '146880742', formGuid: '0c4ba236-f7b7-496b-8245-95cffe9304ab', questionFormGuid: '25f798a1-51e7-4a5c-951d-cb3d05164b39' },
  // questionFormGuid: form HubSpot Domande_GiornataVIP_05122026 (solo notifica, nessuna sequenza email).
  calVip: 'https://cal.com/stefano-volpe-vocal/giornata-vip',
  cal: 'https://cal.com/stefano-volpe-vocal/colloquio-conoscitivo-30-min',
  linkedin: 'https://www.linkedin.com/in/stefanovolpe/', // TODO: verificare URL
  address: 'Via San Domenico, 7 · 40124 Bologna',
  vat: '03482951203',
};

export const nav = [
  // Indirizzi identici a quelli del sito attuale (SEO). Menu deciso il 4/12/2026.
  { label: 'Il percorso', href: '/vocal-coaching/' },
  { label: 'Per le aziende', href: '/per-le-aziende/' },
  { label: 'Impara in 6 ore', href: '/impara-a-parlare-in-6-ore/' },
  { label: 'Professionisti', href: '/liberi-professionisti/' },
  { label: 'Storie', href: '/testimonianze/' },
  { label: 'Chi sono', href: '/stefano-volpe-bio/' },
];

// Link solo nel footer (KPI Coaching, Contatti, Approfondimenti)
export const footerExtra: { label: string; href: string }[] = [
  { label: 'KPI Coaching', href: '/kpi-coaching/' },
  { label: 'Approfondimenti', href: '/approfondimenti/' },
  { label: 'Contatti', href: '/contatti/' },
];
