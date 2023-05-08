<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wsc_se_2022_module_a' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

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
define( 'AUTH_KEY',         '6;NS-_w!y}E]vFstJfUcz71Gvb?Reb6-,P~Q} ;]>D_=cuTjsMvrxo+ gL(h:LIW' );
define( 'SECURE_AUTH_KEY',  '8RRlH$&Mgz%`AAYn}Y?hO9MabSy_Fr<pL*G-8;s>Zs.$VZgsavgL5_=  P0SHnU#' );
define( 'LOGGED_IN_KEY',    '_x+Maqg(8cu&a.=EnJ`.%rd4bHZ`o]sAb>;?+5tw:b3xsOBvCCVBnYRFzD%iWqMY' );
define( 'NONCE_KEY',        's6!IjVF*VMw=;>s_J^i2Hic~:yK[(lO*5n<|@cW&VI;.z?+e]&yaOI!K4^Nh)KX<' );
define( 'AUTH_SALT',        '0I}h E)L#kn!X@z$u?)EY$([HSPR0fynOYv*eAFk!I2f{0Tyc5[)}=Bk|=}9bR$F' );
define( 'SECURE_AUTH_SALT', 'I1{Hjgqv()jKzbL1:`/MC>Dh|L(6P{*>a/fzVf5VSy? pCwCq}G>)Pf$^!~`[Mo=' );
define( 'LOGGED_IN_SALT',   'UNtNM2{0wd*~4q=i8j^kJU&$=%J&Fr(0g[PGWwZvX F1wC_<&`OYOg$8^0 `W<vq' );
define( 'NONCE_SALT',       'uB +,K?{1o%P&u_qAVS<Z|_ b;5r1Mviu4k<,(*?8f{CaH=LAY).5qW}2F7=L(sH' );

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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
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
