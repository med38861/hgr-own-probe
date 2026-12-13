<?php
// hgr research: ownership probe for own account files (no secrets)
header('Content-Type: text/plain');
$d = __DIR__;
foreach (['hgr-victim-marker.txt', 'st.php', '.'] as $f) {
  $p = $d . '/' . $f;
  clearstatcache(true, $p);
  $s = @stat($p);
  echo $f, ' uid=', $s ? $s['uid'] : 'NA', ' gid=', $s ? $s['gid'] : 'NA', ' mode=', $s ? substr(sprintf('%o', $s['mode']), -4) : 'NA', "\n";
}
echo 'me uid=', getmyuid(), ' posix=', function_exists('posix_getuid') ? posix_getuid() : 'NA', "\n";
