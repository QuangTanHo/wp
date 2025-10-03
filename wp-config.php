<?php
/** Enable W3 Total Cache */
define('WP_CACHE', true); // Added by W3 Total Cache













































/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'ttnaxcnx_2025' );

/** Database username */
define( 'DB_USER', 'ttnaxcnx_ttnail-2025' );

/** Database password */
define( 'DB_PASSWORD', 'DXbw-wA@y9;^' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define('DISABLE_WP_CRON', true);

define('CONCATENATE_SCRIPTS', false);

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '},T=kPHm@2@vZQ#:5~d`?9 Sojy=hYZ]7L4C%~q@)+?[#tiVq:.ncQ:#Z/z(X;kF' );
define( 'SECURE_AUTH_KEY',  ',CN_-5;Y3rNp]f)jZ64[Y,= #o7zw[K8otnE_TXi&7;${;yIO|A2;-uxLi0|8wMI' );
define( 'LOGGED_IN_KEY',    'v)7L!-8)x`ZL|F{nwT~ih#*P<FH-sFh._WjQ#oYn.+3.Occ#bbP4&nWe~4{!rf1B' );
define( 'NONCE_KEY',        '+AlwbAK{1WOm+044.T-Yi_-dNZ4<jFo =)tKF^~2Cd7%:j2Gu&XEXeF*1*xXP#Ag' );
define( 'AUTH_SALT',        'nfb!BC9NM<-]L3_.`y7# :Gx4$yp[gD!&6F0)7nGoJ+dPojg6CbG8Q+6W;S#[Z*>' );
define( 'SECURE_AUTH_SALT', '2 ,((^o!<[Q??[,M2txw7h;.n1VNS@PdhR%gfu;b$pMtm%Z|4Q$nc9<k05j~EZ*]' );
define( 'LOGGED_IN_SALT',   '&+A`s~$L4ON*d-5MRl}%ZtNW:u}ioj(z5a;rC_2r2_eqwsyM{Lw(%xZS#?2Ieo|f' );
define( 'NONCE_SALT',       '|mz~4E,*{eU^%Mk;vR>?N$:(OJ~>,K_[Fo-b]$O=`X)n0ExsA>%%)i9O .)J em{' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
