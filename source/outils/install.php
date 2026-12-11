<?php
define('WP_INSTALLING', true);
$_SERVER['HTTP_HOST']='localhost:8080';
require '/home/user/trionfo/wp/core/wp-load.php';
require_once ABSPATH.'wp-admin/includes/upgrade.php';
if (!is_blog_installed()) {
  $r = wp_install('Trionfo', 'admin', 'admin@example.test', false, '', 'admin-local-' . bin2hex(random_bytes(4)), 'fr_FR');
  echo "installed\n";
}
update_option('WPLANG','fr_FR');
update_option('blogdescription','Pizzeria au feu de bois depuis 1989, Paris 17e');
update_option('timezone_string','Europe/Paris');
update_option('date_format','j F Y');
update_option('permalink_structure','/%postname%/');
update_option('default_comment_status','closed');
update_option('default_ping_status','closed');
switch_theme('trionfo');
// nettoyage contenu par défaut
foreach (get_posts(['post_type'=>['post','page'],'post_status'=>'any','numberposts'=>-1]) as $p) wp_delete_post($p->ID, true);
foreach (get_comments() as $c) wp_delete_comment($c->comment_ID, true);

$pages = [
 'accueil' => ['Accueil', ''],
 'menu' => ['Le menu', ''],
 'mentions-legales' => ['Mentions légales', file_get_contents(__DIR__.'/legal-mentions.html')],
 'confidentialite' => ['Politique de confidentialité', file_get_contents(__DIR__.'/legal-confidentialite.html')],
 'cookies' => ['Gestion des cookies', file_get_contents(__DIR__.'/legal-cookies.html')],
];
$ids=[];
foreach ($pages as $slug=>[$t,$c]) {
  $ids[$slug] = wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$t,'post_content'=>$c,'comment_status'=>'closed']);
}
update_option('show_on_front','page');
update_option('page_on_front',$ids['accueil']);
update_option('wp_page_for_privacy_policy',$ids['confidentialite']);
flush_rewrite_rules(true);
print_r($ids);
