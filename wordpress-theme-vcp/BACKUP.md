# Tema WordPress "vcp" (copia del sito online)

Copia esatta della cartella `wp-content/themes/vcp` presa dal server di vocalcoachingproject.net (Register, WordPress Start) il 12 dicembre 2026 alle 18:11, versione 1.0.7.

È il tema che serve davvero il sito. Il codice Astro nella radice della repo è fermo al 25 novembre 2026 e non contiene la Giornata VIP: le pagine aggiornate stanno qui, in `pages/*.body.html`.

Per ripristinare: zippare la cartella `wordpress-theme-vcp` come `vcp/` e caricarla da Aspetto › Temi › Aggiungi › Carica tema › Sostituisci, poi Purge Cache.

Database e media (`wp-content/uploads`) non sono qui: hanno i backup giornalieri di Register (ultimi 3 giorni).

## Modifiche fatte dopo il backup

- 12 dic 2026, 18:20: in `pages/impara-a-parlare-in-6-ore.body.html` aggiunta la sezione `#prenota-dopo-perchi` (riga "Non serve sapere già cosa cambiare..." con i bottoni Prenota e Ho qualche domanda) tra "Per chi è" e le domande frequenti. Caricata sul server dal File Manager di Register.
- 17 dic 2026: versione 1.0.8 caricata da Aspetto › Temi (Sostituisci) e cache svuotata. Nuovi articoli /myskema/ e /public-speaking-per-ceo/, redirect /corsi/, /servizi/, /perche-vocal-coaching/, qualifica di Stefano nella descrizione della Giornata VIP. Il tema di questa cartella è di nuovo identico a quello online.
- Problema aperto: /myskema/ (con la barra finale) viene rimandato alla home prima di arrivare a WordPress, mentre /myskema senza barra mostra l'articolo. Lo stesso succede a /vocal-coach-per-chi/. Probabile regola nel .htaccess o nel pannello di Register, da controllare.
- 17 dic 2026, pomeriggio: versione 1.0.9 con tre nuovi articoli (/come-parlare-in-consiglio-di-amministrazione/, /come-non-essere-interrotti-in-riunione/, /voce-autorevole/).
- 17 dic 2026, sera: versione 1.0.10, redirect 301 canonici nel tema (www verso senza www, barra finale sulle pagine del sito nuovo), in functions.php > vcp_canonical_target().
