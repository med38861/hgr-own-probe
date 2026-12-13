<?php
// hgr research: ownership/mode probe for own account files (no secrets)
header('Content-Type: text/plain');
$d = __DIR__;
foreach (['hgr-victim-marker.txt', 'st.php', '.', 'sub', 'sub/deep-marker.txt'] as $f) {
  $p = $d . '/' . $f; clearstatcache(true, $p); $s = @stat($p);
  echo $f, ' uid=', $s ? $s['uid'] : 'NA', ' mode=', $s ? substr(sprintf('%o', $s['mode']), -4) : 'NA', "\n";
}
