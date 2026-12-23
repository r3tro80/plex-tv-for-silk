<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function fail($msg,$status=400){http_response_code($status);echo json_encode(['success'=>false,'error'=>$msg]);exit;}
function esc($v){return htmlspecialchars((string)$v,ENT_XML1|ENT_QUOTES,'UTF-8');}
if($_SERVER['REQUEST_METHOD']!=='POST')fail('Metodo non consentito',405);
if(!empty($_SERVER['HTTP_ORIGIN'])){
 $origin=parse_url($_SERVER['HTTP_ORIGIN']);$host=parse_url('http://'.($_SERVER['HTTP_HOST']??''));
 if(($origin['host']??null)!==($host['host']??null)||($origin['port']??null)!==($host['port']??null))fail('Origine non consentita',403);
}
if(stripos($_SERVER['CONTENT_TYPE']??'','application/json')!==0)fail('Formato non valido',415);
$d=json_decode(file_get_contents('php://input'),true);if(!is_array($d))fail('JSON non valido');
$path=__DIR__.'/config.xml';$h=fopen($path,'r+');if(!$h)fail('Configurazione non disponibile',500);if(!flock($h,LOCK_EX))fail('Lock non disponibile',500);$xml=stream_get_contents($h);
function setTag($xml,$key,$value){$pattern='~<'.$key.'>.*?</'.$key.'>~s';$result=preg_replace_callback($pattern,fn()=>'<'.$key.'>'.esc($value).'</'.$key.'>',$xml,1,$count);if($count!==1)fail('Campo mancante: '.$key,500);return $result;}
// Verifica la nuova radice prima di modificare la configurazione privata.
if ($xml === false || strpos($xml, '<piumastreamConfig>') === false || strpos($xml, '</piumastreamConfig>') === false) {
  fail('Il file config.xml non sembra valido: la radice deve essere piumastreamConfig.', 500);
}

// Aggiunge la lingua all'inizio solo se il campo è assente.
if (!preg_match('~<activeLanguage>~', $xml)) {
  $xml = str_replace('<piumastreamConfig>', "<piumastreamConfig>\n  <activeLanguage>English</activeLanguage>", $xml);
}
foreach(['server','token','playlistUrl','activeTheme','activeLanguage'] as $k){if(!is_string($d[$k]??null))fail('Campo non valido: '.$k);$xml=setTag($xml,$k,trim($d[$k]));}
foreach(['plexEnabled'=>[0,1],'autoPlayNext'=>[0,1],'nextEpisodeCountdown'=>[0,5,10,15,30],'resumeCountdown'=>[0,3,5,10,15,30],'recentLimit'=>[10,20,30,50,100],'posterSize'=>[100,132,160,190]] as $k=>$allowed){$v=$d[$k]??null;if(!is_scalar($v)||!in_array((string)$v,array_map('strval',$allowed),true))fail('Valore non valido: '.$k);$xml=setTag($xml,$k,$v);}
$q=$d['transcodeQuality']??'';if(!in_array($q,['480p-1.5','720p-3','720p-4','1080p-6','1080p-8','1080p-12'],true))fail('Qualità non valida');$xml=setTag($xml,'transcodeQuality',$q);
$ids=$d['includedLibraries']??null;if(!is_array($ids))fail('Librerie non valide');foreach($ids as $id)if(!is_scalar($id)||!preg_match('/^\d+$/',(string)$id))fail('ID libreria non valido');$xml=setTag($xml,'includedLibraries',implode(',',array_unique($ids)));
$slots=$d['channels']??null;if(!is_array($slots)||count($slots)!==10)fail('Servono dieci slot');$block='<channels>';
foreach(array_values($slots) as $i=>$s){if(!is_array($s)||!in_array($s['enabled']??'', ['0','1'],true))fail('Stato slot non valido');$block.="\n    <channel slot=\"".($i+1)."\">";foreach(['enabled','tvgId','name','url','logo'] as $k){if(!is_string($s[$k]??null))fail('Campo slot non valido');$block.="\n      <$k>".esc(trim($s[$k]))."</$k>";}$block.="\n    </channel>";}$block.="\n  </channels>";
$xml=preg_replace_callback('~<channels>.*?</channels>~s',fn()=>$block,$xml,1,$count);if($count!==1)fail('Sezione canali mancante',500);
rewind($h);if(!ftruncate($h,0)||fwrite($h,$xml)!==strlen($xml)||!fflush($h))fail('Scrittura non riuscita',500);flock($h,LOCK_UN);fclose($h);echo json_encode(['success'=>true]);
