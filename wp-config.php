<?php
@ini_set( 'display_errors', 1 );
@ini_set( 'display_startup_errors', 1 );
error_reporting( E_ALL );

/**
 * Configuraчѕes bсsicas do WordPress para prisma.inf.br
 */

define('DB_NAME', 'db_demoeconti');
define('DB_USER', 'dbaprisma');
define('DB_PASSWORD', 'dba@econti');
define('DB_HOST', 'mysql.prisma.inf.br');
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');

/** Forчar URLs da subpasta */
define('WP_HOME', 'https://prisma.inf.br/wordpress');
define('WP_SITEURL', 'https://prisma.inf.br/wordpress');

/** Chaves кnicas de Autenticaчуo e Salts */
define('AUTH_KEY',         'g[P;X)M_wL#7uX:C_vO`+p6L}E7!mS;8X1{qZ9_K8N@4&c-A2?bF^5tG$3jB%hKm');
define('SECURE_AUTH_KEY',  'b@8Nc_Wq1{xO9[mP#7vL`+u6M!kE;5s8XF^2tG$3jB%hK_4&c-A2?bF)M_wL#7uX');
define('LOGGED_IN_KEY',    'XF^2tG$3jB%hK_4&c-A2?bF)M_wL#7uX:C_vO`+p6L}E7!mS;8X1{qZ9_K8N@4&c');
define('NONCE_KEY',        ':C_vO`+p6L}E7!mS;8X1{qZ9_K8N@4&c-A2?bF^2tG$3jB%hK_4&c-A2?bF)M_wL');
define('AUTH_SALT',        '8X1{qZ9_K8N@4&c-A2?bF^2tG$3jB%hK_4&c-A2?bF)M_wL#7uX:C_vO`+p6L}E7');
define('SECURE_AUTH_SALT', 'jB%hK_4&c-A2?bF)M_wL#7uX:C_vO`+p6L}E7!mS;8X1{qZ9_K8N@4&c-A2?bF^2t');
define('LOGGED_IN_SALT',   '-A2?bF)M_wL#7uX:C_vO`+p6L}E7!mS;8X1{qZ9_K8N@4&c-A2?bF^2tG$3jB%hK');
define('NONCE_SALT',       'mS;8X1{qZ9_K8N@4&c-A2?bF^2tG$3jB%hK_4&c-A2?bF)M_wL#7uX:C_vO`+p6L');

/** Prefixo das tabelas */
$table_prefix = 'wp_';

/** Depuraчуo ativa */
/*define( 'WP_DEBUG', true );
define( 'WP_DEBUG_DISPLAY', true );*/

define( 'WP_DEBUG_LOG', true );

define( 'WP_DEFAULT_THEME', 'twentytwentyfour' );
define( 'WP_MEMORY_LIMIT', '256M' );

/* Isto щ tudo, pode parar de editar! :) */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

require_once(ABSPATH . 'wp-settings.php');
