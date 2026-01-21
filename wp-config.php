<?php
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
define( 'DB_NAME', 'avitas' );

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
define( 'AUTH_KEY',         'L3R=&V%?K,rSD6zXlv*6Kzxv!lI!0]j>4-aJ)gM]&9vuZ*R{GX&s4^f IN+1p%&;' );
define( 'SECURE_AUTH_KEY',  'rSDW<>f/?VhU3{5d?z:d-I/:|h5PG.o5^,3)%e!g1mV|b@=`#(i_!2n$k =>.Kv4' );
define( 'LOGGED_IN_KEY',    'Mu;ERg#!7]ZoPPA<1:BbMyS7Rt_J(c-0Gn4H7*pYgmkzEsP13,MkxSymu0+hhSw7' );
define( 'NONCE_KEY',        '=qWt[:n#cFGapp6Slh_~f8GO$=CrYa=-f;k4<9MlSZ>TjZe!9/EfuS`}P)Y0(`iw' );
define( 'AUTH_SALT',        '.DX(] ?Satv^u(]:t/4%6v35<Mv[tZe6=`:wmHt#yj6o*w27uVU3x4Q q^!No7yO' );
define( 'SECURE_AUTH_SALT', 'G=@%?`NPp_d.C5R8T}rWlRExA^p}F-r37K/G+.07]n7wN)6(4!9L(,h|N-oY/ZDq' );
define( 'LOGGED_IN_SALT',   'Eys/&EM-K&]ls//(?v [qC0HS;@8#Z_*V-2(x d>~ Fob7,2D-GxnY{+C*g}A}NY' );
define( 'NONCE_SALT',       '+5^aB:)ulwlI1C*7t0WgxL,cult{<H2~J6`wc`,]89n&OubePGjyKfK#uZ*,,|/6' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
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
