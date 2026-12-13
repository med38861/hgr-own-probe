<?php
// hgr research: inspect OWN PocketBase instance metadata + listening sockets (own account NSe15)
header('Content-Type: text/plain');
$h = getenv('HOME') ?: '/home/u529310606';
echo "HOME=$h\n";
foreach (glob($h.'/.pocketbase/*') as $d) {
  echo "== $d\n";
  foreach (array_merge(glob($d.'/*'), glob($d.'/pb_migrations/*'), glob($d.'/pb_hooks/*')) as $f) { echo $f,' ',@filesize($f),"\n"; }
  echo "-- console.log\n", @substr(file_get_contents($d.'/console.log'),0,1500), "\n";
  foreach (glob($d.'/pb_migrations/*') as $m) { echo "-- $m\n", substr(@file_get_contents($m),0,1500), "\n"; }
}
echo "-- tcp listen\n";
foreach (['/proc/net/tcp','/proc/net/tcp6'] as $t) { $l=@file($t); if(!$l){echo "$t unreadable\n";continue;} foreach($l as $row){ $c=preg_split('/\s+/',trim($row)); if(isset($c[3]) && $c[3]==='0A'){ echo $t,' ',$c[1],' uid=',$c[7],"\n"; } } }
echo "-- unix\n"; $u=@file('/proc/net/unix'); if($u){ foreach($u as $row){ if(stripos($row,'pocketbase')!==false||stripos($row,'pb-')!==false) echo trim($row),"\n"; } } else echo "unreadable\n";
