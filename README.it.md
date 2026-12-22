# Plex & TV per Amazon Silk

Interfaccia web multilingua per Plex e TV in diretta, installabile sul proprio server e pensata per Amazon Echo Show e il browser Amazon Silk, utilizzabile anche su smartphone, tablet e browser desktop.

[Scarica ultima release](https://github.com/r3tro80/plex-tv-for-silk/releases/latest) · Licenza MIT

[English](README.md) · [Novità](CHANGELOG.md) · [Sicurezza](SECURITY.md)

## Funzioni

Ricerca e navigazione Plex, continua a guardare, riprodotti di recente, ripresa, autoplay, qualità di transcodifica, audio e sottotitoli, stato di visione, informazioni e scansione librerie. Dieci slot TV configurabili, importazione M3U, nove temi e cinque lingue.

## Schermate

Fotografie reali di Plex & TV in esecuzione su Amazon Echo Show con Silk:

| TV in diretta su Echo Show | Riproduzione Plex su Echo Show |
|---|---|
| <a href="screenshots/11-echo-show-live-tv.webp"><img src="screenshots/11-echo-show-live-tv.webp" alt="TV in diretta su Echo Show" width="420"></a> | <a href="screenshots/12-echo-show-plex.webp"><img src="screenshots/12-echo-show-plex.webp" alt="Riproduzione Plex su Echo Show" width="420"></a> |

### Interfaccia browser

| Libreria Plex e cronologia | Riproduzione episodio Plex |
|---|---|
| <a href="screenshots/01-plex-home.webp"><img src="screenshots/01-plex-home.webp" alt="Libreria Plex e cronologia" width="420"></a> | <a href="screenshots/03-plex-player.webp"><img src="screenshots/03-plex-player.webp" alt="Riproduzione episodio Plex" width="420"></a> |

| TV in diretta su desktop | Impostazioni e temi |
|---|---|
| <a href="screenshots/05-live-tv-desktop.webp"><img src="screenshots/05-live-tv-desktop.webp" alt="TV in diretta su desktop" width="420"></a> | <a href="screenshots/02-settings.webp"><img src="screenshots/02-settings.webp" alt="Impostazioni e temi" width="420"></a> |

<details>
<summary>Altre schermate</summary>

| Informazioni film | Impostazioni di riproduzione |
|---|---|
| <a href="screenshots/07-content-information.webp"><img src="screenshots/07-content-information.webp" alt="Informazioni film" width="420"></a> | <a href="screenshots/08-playback-settings.webp"><img src="screenshots/08-playback-settings.webp" alt="Impostazioni di riproduzione" width="420"></a> |

| TV in diretta — Rai 1 | TV in finestra compatta |
|---|---|
| <a href="screenshots/04-live-tv-rai.webp"><img src="screenshots/04-live-tv-rai.webp" alt="TV in diretta — Rai 1" width="420"></a> | <a href="screenshots/06-live-tv-compact.webp"><img src="screenshots/06-live-tv-compact.webp" alt="TV in finestra compatta" width="420"></a> |

| Player Plex compatto | Layout responsive stretto |
|---|---|
| <a href="screenshots/09-compact-player.webp"><img src="screenshots/09-compact-player.webp" alt="Player Plex compatto" width="420"></a> | <a href="screenshots/10-mobile-layout.webp"><img src="screenshots/10-mobile-layout.webp" alt="Layout responsive stretto" width="420"></a> |

</details>

Le schermate sono illustrative; locandine, loghi e fotogrammi appartengono ai rispettivi titolari dei diritti. I dati di connessione sono oscurati.

## Installazione

Scaricare `Plex-TV-for-Silk-v1.0.0.zip` dalla sezione Releases del repository, quando disponibile.

1. Copiare i file in una cartella dedicata del server web con PHP (consigliato PHP 8.2).
2. Copiare `config.example.xml` in `config.xml` oppure lasciare che `config.php` lo crei al primo avvio. Consentire al processo PHP la scrittura necessaria.
3. Limitare l'accesso agli utenti fidati e impedire l'accesso HTTP diretto a `config.xml`. Consultare [SECURITY.md](SECURITY.md).
4. Aprire `index.html` tramite HTTP/HTTPS, non come file locale.
5. Configurare Plex e/o i canali TV dalle impostazioni e salvare.

Non sono inclusi token personali o flussi TV. Utilizzare solo sorgenti autorizzate. Il browser deve raggiungere il server Plex e i flussi; CORS, HTTPS, DRM e codec possono limitare la riproduzione. HLS.js e font sono caricati da CDN esterne.

## Traduzioni

Usare `translator-template.xml`, impostare il locale e compilare le traduzioni senza modificare ID, source e segnaposto. Salvare il file nella cartella `languages/`. Inglese come lingua di fallback.

## Licenza

Il codice originale del progetto è distribuito con [licenza MIT](LICENSE). Le risorse di terzi mantengono le rispettive licenze. Progetto indipendente, non affiliato a Plex, Amazon o emittenti. Marchi e risorse di terzi appartengono ai rispettivi titolari. I loghi delle emittenti della configurazione privata non sono inclusi in attesa di verifica dei diritti.
