<?php
// Config
$root = __DIR__;
$exclude = [
  '/vendor/', '/googleclient/vendor/', '/node_modules/', '/.git/', '/cache/', '/storage/',
  '/backups/', '/logs/'
];
$patterns = [
  'hititbet',
  'eval(',
  'base64_decode',
  'gzinflate',
  'str_rot13',
  'preg_replace("/e"',
  'Googlebot',
  'bingbot'
];

// Helper: should we skip a path?
function skipPath($path, $exclude) {
  foreach ($exclude as $ex) {
    if (strpos($path, $ex) !== false) return true;
  }
  return false;
}

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));

foreach ($it as $file) {
  if (!$file->isFile()) continue;
  $path = str_replace('\\','/',$file->getPathname());

  if (skipPath($path, $exclude)) continue;
  if (!preg_match('/\.(php|phtml|html?|js|css|txt)$/i', $path)) continue;

  $contents = @file_get_contents($path);
  if ($contents === false) continue;

  // Show line + context for each pattern
  foreach ($patterns as $p) {
    if (stripos($contents, $p) !== false) {
      $lines = explode("\n", $contents);
      foreach ($lines as $num => $line) {
        if (stripos($line, $p) !== false) {
          echo "<b>Match '{$p}'</b> in <code>{$path}</code> on line ".($num+1).": ";
          echo htmlspecialchars(substr($line, 0, 400));
          echo "<br>\n";
        }
      }
    }
  }

  // Detect large embedded base64 payloads and preview decoded text
  if (preg_match_all('/base64_decode\s*\(\s*[\'"]([A-Za-z0-9+\/=]{200,})[\'"]\s*\)/i', $contents, $m)) {
    foreach ($m[1] as $chunk) {
      $decoded = @base64_decode($chunk);
      if ($decoded !== false) {
        // keep printable chars only
        $preview = preg_replace('/[^\P{C}\n\r\t]+/u', '', $decoded);
        $preview = substr($preview, 0, 300);
        echo "<b>Decoded base64 payload in</b> <code>{$path}</code>: <pre>" . htmlspecialchars($preview) . "</pre>\n";
      }
    }
  }
}
echo "<hr>Scan complete.";
