<?php
$root='/home/user/trionfo/wp/core';
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
// Fichiers sensibles ou inutiles en public : 404 (équivalent des règles .htaccess de mise en ligne).
if (preg_match('#(^|/)\.|\.(log|sql|gz|bak|zip|ini|md)$|^/(readme\.html|license\.txt|wp-config\.php|wp-config-sample\.php)$|^/wp-content/(themes|plugins)/.*\.php$#i',$path)) { http_response_code(404); exit; }
if ($path!=='/' && is_file($root.$path) && !str_ends_with($path,'.php')) return false;
if (is_file($root.$path) && str_ends_with($path,'.php')) { chdir(dirname($root.$path)); require $root.$path; return; }
chdir($root); require $root.'/index.php';
