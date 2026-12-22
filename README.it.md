# Plex & TV per Amazon Silk

Interfaccia web multilingua per Plex e TV in diretta, installabile sul proprio server e pensata per Amazon Echo Show e il browser Amazon Silk, utilizzabile anche su smartphone, tablet e browser desktop.

Repository: `plex-tv-for-silk`.

[English](README.md) · [Novità](CHANGELOG.md) · [Sicurezza](SECURITY.md)

## Funzioni

Ricerca e navigazione Plex, continua a guardare, riprodotti di recente, ripresa, autoplay, qualità di transcodifica, audio e sottotitoli, stato di visione, informazioni e scansione librerie. Dieci slot TV configurabili, importazione M3U, nove temi e cinque lingue.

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
