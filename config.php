<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$configFile = __DIR__ . '/config.xml';

// Configurazione iniziale predefinita
$defaultConfig = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<piumastreamConfig>

  <activeLanguage>English</activeLanguage>
  <activeTheme>piuma-dark</activeTheme>

  <plexEnabled>0</plexEnabled>
  <server></server>
  <token></token>
  <includedLibraries></includedLibraries>
  <transcodeQuality>1080p-8</transcodeQuality>
  <autoPlayNext>1</autoPlayNext>
  <nextEpisodeCountdown>0</nextEpisodeCountdown>
  <resumeCountdown>5</resumeCountdown>
  <recentLimit>50</recentLimit>
  <posterSize>132</posterSize>
  <playlistUrl></playlistUrl>
  <channels>
    <channel slot="1">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
    <channel slot="2">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
    <channel slot="3">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
    <channel slot="4">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
    <channel slot="5">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
    <channel slot="6">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
    <channel slot="7">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
    <channel slot="8">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
    <channel slot="9">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
    <channel slot="10">
      <enabled>0</enabled>
      <tvgId></tvgId>
      <name></name>
      <url></url>
      <logo></logo>
    </channel>
  </channels>

  <svgLogos>

    <!-- Optional custom SVG logos: add one logo element per identifier here,
         with the SVG markup inside CDATA, as shown in the example below.
         TV logos are selected by matching tvg-id to the channel's TVG-ID.
         Use the reserved tvg-id="plex" for the Plex source button.
         If the Plex SVG is missing or invalid, the button displays PLEX.
         Use currentColor to match the active theme. -->

    <logo tvg-id="logo.test"><![CDATA[
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 124 76">
        <g fill="currentColor">
          <path d="M2 2H10V26H28V34H2Z"/>
          <path fill-rule="evenodd" d="M46 1C25 1 25 35 46 35C67 35 67 1 46 1ZM46 9C36 9 36 27 46 27C56 27 56 9 46 9Z"/>
          <path d="M91 5L86 11C72 2 65 19 74 25C77 28 82 28 85 26V22H77V15H93V30C80 41 63 33 63 18C63 3 79 -4 91 5Z"/>
          <path fill-rule="evenodd" d="M108 1C87 1 87 35 108 35C129 35 129 1 108 1ZM108 9C98 9 98 27 108 27C118 27 118 9 108 9Z"/>
          <path d="M2 42H29V50H19.5V74H11.5V50H2Z"/>
          <path d="M34 42H59V50H42V54H57V61H42V66H59V74H34Z"/>
          <path d="M91 46L86 52C77 45 68 51 77 54L83 56C101 62 91 82 72 73L64 68L69 62C80 71 89 65 81 63L73 60C55 53 73 33 91 46Z"/>
          <path d="M95 42H122V50H112.5V74H104.5V50H95Z"/>
        </g>
      </svg>
    ]]></logo>

  </svgLogos>

  <themes>

    <theme id="piuma-dark" name="piumaStream (Default)" scheme="dark" font="Inter">
      <colors>
        <color name="bg" value="#25292E" />
        <color name="panel" value="#2C3137" />
        <color name="surface-soft" value="#343A41" />
        <color name="text" value="#F2F4F5" />
        <color name="muted" value="#BCC2C7" />
        <color name="accent" value="#43C2D6" />
        <color name="accent-hover" value="#65D2E2" />
        <color name="border" value="#454D55" />
        <color name="track" value="#48515A" />
        <color name="input-bg" value="#30363D" />
        <color name="white" value="#10272D" />
        <color name="channel-bg" value="#373D44" />
        <color name="channel-text" value="#F2F4F5" />
        <color name="channel-border" value="#454D55" />
        <color name="channel-hover" value="#424B53" />
        <color name="channel-hover-border" value="#64717B" />
        <color name="playerbar-bg" value="#2C3137" />
        <color name="small-bg" value="#373D44" />
        <color name="small-text" value="#F2F4F5" />
        <color name="small-border" value="#454D55" />
        <color name="small-hover" value="#424B53" />
        <color name="episode-bg" value="#373D44" />
        <color name="episode-text" value="#F2F4F5" />
        <color name="episode-border" value="#454D55" />
        <color name="episode-hover" value="#424B53" />
        <color name="close-bg" value="#373D44" />
        <color name="close-text" value="#F2F4F5" />
        <color name="close-border" value="#454D55" />
        <color name="close-hover" value="#424B53" />
      </colors>
    </theme>

    <theme id="plex-dark" name="Plex" scheme="dark" font="IBM Plex Sans">
      <colors>
        <color name="bg" value="#101114" />
        <color name="panel" value="#1B1D22" />
        <color name="surface-soft" value="#292C33" />
        <color name="text" value="#F5F5F5" />
        <color name="muted" value="#AEB3BD" />
        <color name="accent" value="#E5A00D" />
        <color name="accent-hover" value="#F0B323" />
        <color name="border" value="#2F333D" />
        <color name="track" value="#393D47" />
        <color name="input-bg" value="#252830" />
        <color name="white" value="#FFFFFF" />
        <color name="channel-bg" value="#252830" />
        <color name="channel-text" value="#F5F5F5" />
        <color name="channel-border" value="#393D47" />
        <color name="channel-hover" value="#30343E" />
        <color name="channel-hover-border" value="#4A5060" />
        <color name="playerbar-bg" value="#1B1D22" />
        <color name="small-bg" value="#343943" />
        <color name="small-text" value="#FFFFFF" />
        <color name="small-border" value="#444B57" />
        <color name="small-hover" value="#414855" />
        <color name="episode-bg" value="#343943" />
        <color name="episode-text" value="#F5F5F5" />
        <color name="episode-border" value="#515967" />
        <color name="episode-hover" value="#414855" />
        <color name="close-bg" value="#343943" />
        <color name="close-text" value="#F5F5F5" />
        <color name="close-border" value="#515967" />
        <color name="close-hover" value="#414855" />
      </colors>
    </theme>

    <theme id="azure" name="Azure" scheme="light" font="Manrope">
      <colors>
        <color name="bg" value="#F3F7FA" />
        <color name="panel" value="#FFFFFF" />
        <color name="surface-soft" value="#EAF2F7" />
        <color name="text" value="#17324A" />
        <color name="muted" value="#607789" />
        <color name="accent" value="#00A8E0" />
        <color name="accent-hover" value="#008FC2" />
        <color name="border" value="#D5E3EC" />
        <color name="track" value="#DCE7EE" />
        <color name="input-bg" value="#F7FAFC" />
        <color name="white" value="#FFFFFF" />
        <color name="channel-bg" value="#EAF2F7" />
        <color name="channel-text" value="#24445B" />
        <color name="channel-border" value="#D5E3EC" />
        <color name="channel-hover" value="#DCECF5" />
        <color name="channel-hover-border" value="#B9D7E7" />
        <color name="playerbar-bg" value="#FFFFFF" />
        <color name="small-bg" value="#DCE7ED" />
        <color name="small-text" value="#24445B" />
        <color name="small-border" value="#B9CBD6" />
        <color name="small-hover" value="#CCDCE5" />
        <color name="episode-bg" value="#C7D8E2" />
        <color name="episode-text" value="#23465C" />
        <color name="episode-border" value="#A9C0CE" />
        <color name="episode-hover" value="#B6CCD9" />
        <color name="close-bg" value="#C7D8E2" />
        <color name="close-text" value="#23465C" />
        <color name="close-border" value="#A9C0CE" />
        <color name="close-hover" value="#B6CCD9" />
      </colors>
    </theme>
	
    <theme id="netflix" name="Netflix" scheme="dark" font="Inter">
        <colors>
            <color name="bg" value="#141414" />
            <color name="panel" value="#181818" />
            <color name="surface-soft" value="#303030" />
            <color name="text" value="#FFFFFF" />
            <color name="muted" value="#B3B3B3" />
            <color name="accent" value="#E50914" />
            <color name="accent-hover" value="#B20710" />
            <color name="border" value="#383838" />
            <color name="track" value="#454545" />
            <color name="input-bg" value="#292929" />
            <color name="white" value="#FFFFFF" />
            <color name="channel-bg" value="#292929" />
            <color name="channel-text" value="#FFFFFF" />
            <color name="channel-border" value="#454545" />
            <color name="channel-hover" value="#383838" />
            <color name="channel-hover-border" value="#666666" />
            <color name="playerbar-bg" value="#181818" />
            <color name="small-bg" value="#383838" />
            <color name="small-text" value="#FFFFFF" />
            <color name="small-border" value="#555555" />
            <color name="small-hover" value="#4A4A4A" />
            <color name="episode-bg" value="#383838" />
            <color name="episode-text" value="#FFFFFF" />
            <color name="episode-border" value="#666666" />
            <color name="episode-hover" value="#4A4A4A" />
            <color name="close-bg" value="#383838" />
            <color name="close-text" value="#FFFFFF" />
            <color name="close-border" value="#666666" />
            <color name="close-hover" value="#4A4A4A" />
        </colors>
    </theme>
	
    <theme id="google" name="Google" scheme="light" font="Roboto">
        <colors>
            <color name="bg" value="#F8F9FA" />
            <color name="panel" value="#FFFFFF" />
            <color name="surface-soft" value="#F1F3F4" />
            <color name="text" value="#202124" />
            <color name="muted" value="#5F6368" />
            <color name="accent" value="#4285F4" />
            <color name="accent-hover" value="#3367D6" />
            <color name="border" value="#DADCE0" />
            <color name="track" value="#E8EAED" />
            <color name="input-bg" value="#FFFFFF" />
            <color name="white" value="#FFFFFF" />
            <color name="channel-bg" value="#F1F3F4" />
            <color name="channel-text" value="#202124" />
            <color name="channel-border" value="#DADCE0" />
            <color name="channel-hover" value="#E8EAED" />
            <color name="channel-hover-border" value="#BDC1C6" />
            <color name="playerbar-bg" value="#FFFFFF" />
            <color name="small-bg" value="#E8EAED" />
            <color name="small-text" value="#3C4043" />
            <color name="small-border" value="#DADCE0" />
            <color name="small-hover" value="#D2E3FC" />
            <color name="episode-bg" value="#D2E3FC" />
            <color name="episode-text" value="#174EA6" />
            <color name="episode-border" value="#AECBFA" />
            <color name="episode-hover" value="#AECBFA" />
            <color name="close-bg" value="#D2E3FC" />
            <color name="close-text" value="#174EA6" />
            <color name="close-border" value="#AECBFA" />
            <color name="close-hover" value="#AECBFA" />
        </colors>
    </theme>

    <theme id="home-assistant" name="Home Assistant" scheme="dark" font="Roboto">
        <colors>
            <color name="bg" value="#111820" />
            <color name="panel" value="#1C252D" />
            <color name="surface-soft" value="#263640" />
            <color name="text" value="#FFFFFF" />
            <color name="muted" value="#B0BEC5" />
            <color name="accent" value="#03A9F4" />
            <color name="accent-hover" value="#039BE5" />
            <color name="border" value="#37474F" />
            <color name="track" value="#37474F" />
            <color name="input-bg" value="#263238" />
            <color name="white" value="#FFFFFF" />
            <color name="channel-bg" value="#263238" />
            <color name="channel-text" value="#ECEFF1" />
            <color name="channel-border" value="#455A64" />
            <color name="channel-hover" value="#37474F" />
            <color name="channel-hover-border" value="#546E7A" />
            <color name="playerbar-bg" value="#1C252D" />
            <color name="small-bg" value="#37474F" />
            <color name="small-text" value="#FFFFFF" />
            <color name="small-border" value="#546E7A" />
            <color name="small-hover" value="#455A64" />
            <color name="episode-bg" value="#34566A" />
            <color name="episode-text" value="#FFFFFF" />
            <color name="episode-border" value="#03A9F4" />
            <color name="episode-hover" value="#28718F" />
            <color name="close-bg" value="#34566A" />
            <color name="close-text" value="#FFFFFF" />
            <color name="close-border" value="#03A9F4" />
            <color name="close-hover" value="#28718F" />
        </colors>
    </theme>

    <theme id="emerald" name="Emerald" scheme="dark" font="Manrope">
      <colors>
        <color name="bg" value="#081C16" />
        <color name="panel" value="#123A2B" />
        <color name="surface-soft" value="#1B4938" />
        <color name="text" value="#F0FFF6" />
        <color name="muted" value="#A8CDB9" />
        <color name="accent" value="#20B779" />
        <color name="accent-hover" value="#35D493" />
        <color name="border" value="#285A45" />
        <color name="track" value="#345F4B" />
        <color name="input-bg" value="#102D21" />
        <color name="white" value="#FFFFFF" />
        <color name="channel-bg" value="#193D2D" />
        <color name="channel-text" value="#F0FFF6" />
        <color name="channel-border" value="#32664D" />
        <color name="channel-hover" value="#24513B" />
        <color name="channel-hover-border" value="#20B779" />
        <color name="playerbar-bg" value="#123A2B" />
        <color name="small-bg" value="#285A45" />
        <color name="small-text" value="#FFFFFF" />
        <color name="small-border" value="#3D795B" />
        <color name="small-hover" value="#347052" />
        <color name="episode-bg" value="#285A45" />
        <color name="episode-text" value="#F0FFF6" />
        <color name="episode-border" value="#3D795B" />
        <color name="episode-hover" value="#347052" />
        <color name="close-bg" value="#285A45" />
        <color name="close-text" value="#F0FFF6" />
        <color name="close-border" value="#3D795B" />
        <color name="close-hover" value="#347052" />
      </colors>
    </theme>

    <theme id="burgundy" name="Burgundy" scheme="dark" font="Viga">
      <colors>
        <color name="bg" value="#1B0B12" />
        <color name="panel" value="#351522" />
        <color name="surface-soft" value="#48202F" />
        <color name="text" value="#FFF2F5" />
        <color name="muted" value="#D0AAB5" />
        <color name="accent" value="#B83250" />
        <color name="accent-hover" value="#D74767" />
        <color name="border" value="#603044" />
        <color name="track" value="#684052" />
        <color name="input-bg" value="#29101A" />
        <color name="white" value="#FFFFFF" />
        <color name="channel-bg" value="#401C2A" />
        <color name="channel-text" value="#FFF2F5" />
        <color name="channel-border" value="#683447" />
        <color name="channel-hover" value="#542538" />
        <color name="channel-hover-border" value="#B83250" />
        <color name="playerbar-bg" value="#351522" />
        <color name="small-bg" value="#603044" />
        <color name="small-text" value="#FFFFFF" />
        <color name="small-border" value="#80445A" />
        <color name="small-hover" value="#744052" />
        <color name="episode-bg" value="#603044" />
        <color name="episode-text" value="#FFF2F5" />
        <color name="episode-border" value="#80445A" />
        <color name="episode-hover" value="#744052" />
        <color name="close-bg" value="#603044" />
        <color name="close-text" value="#FFF2F5" />
        <color name="close-border" value="#80445A" />
        <color name="close-hover" value="#744052" />
      </colors>
    </theme>

    <theme id="copper" name="Copper" scheme="dark" font="Barlow">
      <colors>
        <color name="bg" value="#171513" />
        <color name="panel" value="#302720" />
        <color name="surface-soft" value="#40342A" />
        <color name="text" value="#FFF7EE" />
        <color name="muted" value="#C5B09B" />
        <color name="accent" value="#C47A42" />
        <color name="accent-hover" value="#DB9258" />
        <color name="border" value="#594638" />
        <color name="track" value="#655344" />
        <color name="input-bg" value="#241E19" />
        <color name="white" value="#FFFFFF" />
        <color name="channel-bg" value="#392D23" />
        <color name="channel-text" value="#FFF7EE" />
        <color name="channel-border" value="#66503D" />
        <color name="channel-hover" value="#4A392B" />
        <color name="channel-hover-border" value="#C47A42" />
        <color name="playerbar-bg" value="#302720" />
        <color name="small-bg" value="#594638" />
        <color name="small-text" value="#FFFFFF" />
        <color name="small-border" value="#80634A" />
        <color name="small-hover" value="#70543E" />
        <color name="episode-bg" value="#594638" />
        <color name="episode-text" value="#FFF7EE" />
        <color name="episode-border" value="#80634A" />
        <color name="episode-hover" value="#70543E" />
        <color name="close-bg" value="#594638" />
        <color name="close-text" value="#FFF7EE" />
        <color name="close-border" value="#80634A" />
        <color name="close-hover" value="#70543E" />
      </colors>
    </theme>

    <theme id="neon-violet" name="Neon Violet" scheme="dark" font="Space Grotesk">
      <colors>
        <color name="bg" value="#130D20" />
        <color name="panel" value="#251638" />
        <color name="surface-soft" value="#35204D" />
        <color name="text" value="#F8F0FF" />
        <color name="muted" value="#C0AED6" />
        <color name="accent" value="#9B59FF" />
        <color name="accent-hover" value="#B47AFF" />
        <color name="border" value="#51366E" />
        <color name="track" value="#59456F" />
        <color name="input-bg" value="#1D1230" />
        <color name="white" value="#FFFFFF" />
        <color name="channel-bg" value="#302044" />
        <color name="channel-text" value="#F8F0FF" />
        <color name="channel-border" value="#5A3D78" />
        <color name="channel-hover" value="#402B59" />
        <color name="channel-hover-border" value="#9B59FF" />
        <color name="playerbar-bg" value="#251638" />
        <color name="small-bg" value="#51366E" />
        <color name="small-text" value="#FFFFFF" />
        <color name="small-border" value="#76529B" />
        <color name="small-hover" value="#654487" />
        <color name="episode-bg" value="#51366E" />
        <color name="episode-text" value="#F8F0FF" />
        <color name="episode-border" value="#76529B" />
        <color name="episode-hover" value="#654487" />
        <color name="close-bg" value="#51366E" />
        <color name="close-text" value="#F8F0FF" />
        <color name="close-border" value="#76529B" />
        <color name="close-hover" value="#654487" />
      </colors>
    </theme>
	
  </themes>
</piumastreamConfig>
XML;

// Crea config.xml soltanto se non esiste
if (!is_file($configFile)) {

    $handle = @fopen($configFile, 'x');

    if ($handle !== false) {
        flock($handle, LOCK_EX);

        $written = fwrite($handle, $defaultConfig);
        $flushed = fflush($handle);

        flock($handle, LOCK_UN);
        fclose($handle);

        if ($written !== strlen($defaultConfig) || !$flushed) {
            @unlink($configFile);

            http_response_code(500);
            echo json_encode([
                'error' => 'Impossibile creare correttamente config.xml. Verifica i permessi della cartella Web.'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

    } elseif (!is_file($configFile)) {
        http_response_code(500);
        echo json_encode([
            'error' => 'Impossibile creare config.xml. Verifica i permessi di scrittura della cartella Web.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

function xmlTextValue(string $xml, string $tag): string {
    $pattern = '~<' . preg_quote($tag, '~') . '\\b[^>]*>(.*?)</' . preg_quote($tag, '~') . '>~si';
    if (!preg_match($pattern, $xml, $match)) return '';
    return html_entity_decode(trim($match[1]), ENT_QUOTES | ENT_XML1, 'UTF-8');
}

function xmlAttribute(string $attributes, string $name): string {
    $pattern = "~\\b" . preg_quote($name, "~") . "\\s*=\\s*([\"\'])(.*?)\\1~si";
    if (!preg_match($pattern, $attributes, $match)) return '';
    return html_entity_decode($match[2], ENT_QUOTES | ENT_XML1, 'UTF-8');
}

if (!is_file($configFile) || !is_readable($configFile)) {
    http_response_code(500);
    echo json_encode(['error' => 'File config.xml non trovato o non leggibile.']);
    exit;
}

// Lettura protetta per evitare letture durante la creazione o scrittura
$handle = fopen($configFile, 'rb');

if ($handle === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Impossibile leggere config.xml.']);
    exit;
}

flock($handle, LOCK_SH);
$xml = stream_get_contents($handle);
flock($handle, LOCK_UN);
fclose($handle);

if ($xml === false || strpos($xml, '<piumastreamConfig>') === false || strpos($xml, '</piumastreamConfig>') === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Il file config.xml non sembra valido: la radice deve essere piumastreamConfig.']);
    exit;
}

// Legge le definizioni dei temi anche dalla configurazione predefinita.
function readThemes(string $xml): array {
    $themes = [];

    if (preg_match_all('~<theme\\b([^>]*)>(.*?)</theme>~si', $xml, $themeMatches, PREG_SET_ORDER)) {
        foreach ($themeMatches as $themeMatch) {
            $colors = [];

            if (preg_match_all('~<color\\b([^>]*)/?>~si', $themeMatch[2], $colorMatches, PREG_SET_ORDER)) {
                foreach ($colorMatches as $colorMatch) {
                    $name = xmlAttribute($colorMatch[1], 'name');
                    $value = xmlAttribute($colorMatch[1], 'value');

                    if ($name !== '' && preg_match('/^[a-z0-9-]+$/', $name) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
                        $colors[$name] = $value;
                    }
                }
            }

            $themes[] = [
                'id' => xmlAttribute($themeMatch[1], 'id'),
                'name' => xmlAttribute($themeMatch[1], 'name'),
                'scheme' => xmlAttribute($themeMatch[1], 'scheme') ?: 'light',
                'font' => xmlAttribute($themeMatch[1], 'font') ?: 'Arial',
                'colors' => $colors
            ];
        }
    }
    return $themes;
}

$themes = readThemes($xml);

if (!$themes) {
    http_response_code(500);
    echo json_encode(['error' => 'Nel file config.xml non è definito alcun tema.']);
    exit;
}

// Rende disponibile il nuovo tema anche con un config.xml precedente.
// Le preferenze, i colori personalizzati e gli identificativi esistenti restano invariati.
$defaultThemes = readThemes($defaultConfig);
$themeIds = array_column($themes, 'id');
if (!in_array('piuma-dark', $themeIds, true)) {
    foreach ($defaultThemes as $defaultTheme) {
        if ($defaultTheme['id'] === 'piuma-dark') {
            array_unshift($themes, $defaultTheme);
            break;
        }
    }
}

foreach ($themes as &$theme) {
    // Aggiorna soltanto le palette standard delle bozze precedenti.
    // Una palette personalizzata nel config.xml privato resta invariata.
    if ($theme['id'] === 'piuma-dark') {
        $previousPalettes = [
            [
                'bg' => '#0E1117',
                'panel' => '#171E26',
                'surface-soft' => '#22323A',
                'text' => '#F5F5F5',
                'muted' => '#ABBFC4',
                'accent' => '#12DDF0',
                'accent-hover' => '#50E9F7',
                'border' => '#30434C',
                'track' => '#364B54',
                'input-bg' => '#202B33',
                'white' => '#08232B',
                'channel-bg' => '#1C2831',
                'channel-text' => '#F5F5F5',
                'channel-border' => '#354A53',
                'channel-hover' => '#263A42',
                'channel-hover-border' => '#4C6570',
                'playerbar-bg' => '#171E26',
                'small-bg' => '#26363F',
                'small-text' => '#F5F5F5',
                'small-border' => '#40555E',
                'small-hover' => '#344852',
                'episode-bg' => '#26363F',
                'episode-text' => '#F5F5F5',
                'episode-border' => '#40555E',
                'episode-hover' => '#344852',
                'close-bg' => '#26363F',
                'close-text' => '#F5F5F5',
                'close-border' => '#40555E',
                'close-hover' => '#344852'
            ],
            [
                'bg' => '#0E1117',
                'panel' => '#171E26',
                'surface-soft' => '#22323A',
                'text' => '#F5F5F5',
                'muted' => '#ABBFC4',
                'accent' => '#00CFB4',
                'accent-hover' => '#27E0C6',
                'border' => '#30434C',
                'track' => '#364B54',
                'input-bg' => '#202B33',
                'white' => '#062720',
                'channel-bg' => '#1C2831',
                'channel-text' => '#F5F5F5',
                'channel-border' => '#354A53',
                'channel-hover' => '#263A42',
                'channel-hover-border' => '#4C6570',
                'playerbar-bg' => '#171E26',
                'small-bg' => '#26363F',
                'small-text' => '#F5F5F5',
                'small-border' => '#40555E',
                'small-hover' => '#344852',
                'episode-bg' => '#26363F',
                'episode-text' => '#F5F5F5',
                'episode-border' => '#40555E',
                'episode-hover' => '#344852',
                'close-bg' => '#26363F',
                'close-text' => '#F5F5F5',
                'close-border' => '#40555E',
                'close-hover' => '#344852'
            ]
        ];
        foreach ($previousPalettes as $previousPalette) {
            if (array_map('strtoupper', $theme['colors']) == $previousPalette) {
                foreach ($defaultThemes as $defaultTheme) {
                    if ($defaultTheme['id'] === 'piuma-dark') {
                        $theme['colors'] = $defaultTheme['colors'];
                        break;
                    }
                }
                break;
            }
        }
    }
    // Mantiene il nome Plex anche nelle installazioni con la precedente etichetta.
    if ($theme['id'] === 'plex-dark' && in_array($theme['name'], ['Plex (Default)', 'Amber (Legacy)'], true)) {
        $theme['name'] = 'Plex';
    }
}
unset($theme);

// Il tema nuovo è il fallback; un tema già selezionato viene rispettato.
$activeTheme = xmlTextValue($xml, 'activeTheme');
if (!in_array($activeTheme, array_column($themes, 'id'), true)) {
    $activeTheme = 'piuma-dark';
}

$allowedTranscodeQualities = [
    '480p-1.5',
    '720p-3',
    '720p-4',
    '1080p-6',
    '1080p-8',
    '1080p-12'
];

$transcodeQuality = xmlTextValue($xml, 'transcodeQuality');

if (!in_array($transcodeQuality, $allowedTranscodeQualities, true)) {
    $transcodeQuality = '1080p-8';
}

$channels = [];
for ($i=1;$i<=10;$i++) {
    preg_match('~<channel slot="'.$i.'">(.*?)</channel>~s',$xml,$m);
    $block=$m[1]??'';
    $slot=[];
    if (preg_match('~<enabled>~', $block)) {
        foreach (['enabled','tvgId','name','url','logo'] as $key) $slot[$key]=xmlTextValue($block,$key);
        $slot['enabled']=$slot['enabled']==='1'?'1':'0';
    } else {
        $mode=xmlTextValue($block,'mode');
        $slot=['enabled'=>in_array($mode,['playlist','custom'],true)?'1':'0',
               'tvgId'=>xmlTextValue($block,'tvgId'), 'name'=>xmlTextValue($block,'customName'),
               'url'=>xmlTextValue($block,'customUrl'), 'logo'=>xmlTextValue($block,'customLogo')];
        if ($mode==='playlist') { $slot['legacyPlaylist']=true; $slot['name']=''; $slot['url']=''; $slot['logo']=''; }
        if ($mode==='custom') $slot['tvgId']='';
    }
    $channels[]=$slot;
}
// Legge tutti i loghi SVG personali per TVG-ID; "plex" è riservato alla sorgente Plex.
$svgLogos = [];
if (preg_match('~<svgLogos\b[^>]*>(.*?)</svgLogos>~s', $xml, $section)) {
    if (preg_match_all('~<logo\b([^>]*)>\s*<!\[CDATA\[(.*?)\]\]>\s*</logo>~s', $section[1], $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) {
            $id = trim(xmlAttribute($match[1], 'tvg-id'));
            if ($id !== '') {
                $svgLogos[$id] = trim($match[2]);
            }
        }
    }
}
echo json_encode([
    'server' => xmlTextValue($xml, 'server'),
    'token' => xmlTextValue($xml, 'token'),
	'transcodeQuality' => $transcodeQuality,
    'playlistUrl' => xmlTextValue($xml, 'playlistUrl'),

    'plexEnabled' => (int)xmlTextValue($xml,'plexEnabled'),
    'includedLibraries' => array_values(array_filter(explode(',',xmlTextValue($xml,'includedLibraries')),'strlen')),
    'autoPlayNext' => (int)xmlTextValue($xml,'autoPlayNext'),
    'nextEpisodeCountdown' => (int)xmlTextValue($xml,'nextEpisodeCountdown'),
    'resumeCountdown' => (int)xmlTextValue($xml,'resumeCountdown'),
    'recentLimit' => (int)xmlTextValue($xml,'recentLimit'),
    'posterSize' => (int)xmlTextValue($xml,'posterSize'),
    'channels' => $channels,
    'svgLogos' => (object)$svgLogos,
    'activeLanguage' => xmlTextValue($xml, 'activeLanguage') ?: 'English',
    'activeTheme' => $activeTheme,
    'themes' => $themes
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
