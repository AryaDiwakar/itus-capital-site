<?php
define( 'DB_NAME', 'itus_capital' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         'Zi&|5Y5`pKkJ?T5-*SX~`Lux1/^asP;!;RrKc-IMVj|F|8G~)6l|$}6o^5dMJZ7X' );
define( 'SECURE_AUTH_KEY',  '/xTzCF]Y`@$Q%|UV_9#=|T]9T0U.97Bq%;T|RT|M[1L/T(0-7A>1/D|Kj^5w?3~%' );
define( 'LOGGED_IN_KEY',    'v|1eM,3|(b?1tI,88h~o,N]^P:5?P!A|:XZk%]^3iQlT%*7;|+hhN]=!{D]0$>bR' );
define( 'NONCE_KEY',        '|>7<.02^|2:|92M&^r+n|H^@o7L?,-[|>M%|Y4Q-|$Qo![O|]M?|0^|@J,|:w3/H' );
define( 'AUTH_SALT',        '+b&|8yH|s?|9?t|1^|Q|K|-|W|A||3|(a|V|_|)|e|I|g|5|Q|3|f|_|r|X|T|Z|' );
define( 'SECURE_AUTH_SALT', '=|Y|t|M|?|J|!|z|x|A|2|T|G|n|9|b|U|_|1|L|S|4|D|0|h|P|p|)|:|&|%|5|+' );
define( 'LOGGED_IN_SALT',   '|w|R|8|K|N|D|m|)|%|*|$|O|3|/|S|?|z|]|V|@|M|]|2|!|#|E|)|B|I|J|6|P' );
define( 'NONCE_SALT',       '|Y|V|T|*|,|)|M|b|K|p|)|{|T|?|M|T|H|l|F|r|Z|W|W|s|B|o|X|J|d|a|C|7' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
