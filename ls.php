<?php
// hgr research: list own probe dir (lstat), no secrets
header('Content-Type: text/plain');
foreach (scandir(__DIR__) as $f) { $p=__DIR__.'/'.$f; $s=@lstat($p); echo $f,' ',is_link($p)?('-> '.readlink($p)):'',' uid=',$s?$s['uid']:'NA',' mode=',$s?substr(sprintf('%o',$s['mode']),-4):'NA',' size=',$s?$s['size']:'NA',"\n"; }
