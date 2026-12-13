<?php
// hgr research: set non-default modes on own (NSe15) test files
header('Content-Type: text/plain');
$d=__DIR__;
@mkdir($d.'/sub');
file_put_contents($d.'/sub/deep-marker.txt',"HGR-DEEP-MARKER\n");
chmod($d.'/hgr-victim-marker.txt',0600);
chmod($d.'/sub/deep-marker.txt',0600);
chmod($d.'/sub',0700);
clearstatcache();
foreach(['hgr-victim-marker.txt','sub','sub/deep-marker.txt'] as $f){$s=stat($d.'/'.$f); echo $f,' uid=',$s['uid'],' mode=',substr(sprintf('%o',$s['mode']),-4),"\n";}
