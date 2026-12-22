<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
// Legge esclusivamente file XML locali con radice e versione riconosciute.
$languages = [];
$directory = realpath(__DIR__ . '/languages');
foreach (glob(__DIR__ . '/languages/*.xml') ?: [] as $file) {
    if (is_link($file) || dirname(realpath($file)) !== $directory || filesize($file) > 2000000) continue;
    $raw = file_get_contents($file);
    if ($raw === false || preg_match('/<!DOCTYPE|<!ENTITY/i', $raw)) continue;
    if (function_exists('simplexml_load_string')) {
        $xml = @simplexml_load_string($raw, 'SimpleXMLElement', LIBXML_NONET);
        if (!$xml || $xml->getName() !== 'plexTvLanguage' || (string)$xml['version'] !== '1') continue;
        $locale = (string)$xml['locale'];
        $translations = [];
        foreach ($xml->entry as $entry) {
            $id = (string)$entry['id'];
            $value = trim((string)$entry->translation);
            if (preg_match('/^[a-zA-Z0-9_.-]+$/', $id) && $value !== '') $translations[$id] = $value;
        }
    } else {
        // Compatibilità con installazioni PHP prive di SimpleXML: formato XML ristretto del progetto.
        if (!preg_match('~^\s*(?:<\?xml[^?]*\?>\s*)?<plexTvLanguage\s+version="1"\s+locale="([a-zA-Z0-9-]+)"\s*>(.*?)</plexTvLanguage>\s*$~s', $raw, $root)) continue;
        $locale = $root[1];
        $translations = [];
        preg_match_all('~<entry\s+id="([a-zA-Z0-9_.-]+)">\s*<source>[^<]*</source>\s*<translation>([^<]*)</translation>\s*</entry>~s', $root[2], $entries, PREG_SET_ORDER);
        foreach ($entries as $entry) {
            $value = trim(html_entity_decode($entry[2], ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            if ($value !== '') $translations[$entry[1]] = $value;
        }
    }
    if (!preg_match('/^[a-zA-Z]{2,8}(?:-[a-zA-Z0-9]{1,8})*$/', $locale) || !$translations) continue;
    $languages[pathinfo($file, PATHINFO_FILENAME)] = ['locale'=>$locale, 'translations'=>$translations];
}
ksort($languages, SORT_NATURAL | SORT_FLAG_CASE);
echo json_encode(['languages'=>(object)$languages], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
