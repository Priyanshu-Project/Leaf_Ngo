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
define( 'DB_NAME', 'leaf_ngo' );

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
define( 'AUTH_KEY',         'U!8Ru<0XYE]k|p1bL)DSpWq~)(0YmeXP3^7AjR46Nz&{td5bG6mLX*j`vZPLKEIP' );
define( 'SECURE_AUTH_KEY',  'dA;hR4<Ybhx_U@=%6zN$Y91TV)AqEvX)tH7vGsS=^k-vY(`~JC8VGfg^NO`)w@Sd' );
define( 'LOGGED_IN_KEY',    'D>X;$My0[f4!=q[5^$?4U1gUGy%1U=[GI99$3A3[a|h&OI2Ze`HN_{UG#A5k9kNL' );
define( 'NONCE_KEY',        'p2X:v/]rMa8pi8tT%JB59O*ctgl4$>^8JO<OmRS[cB{Sl0evpYeRu@Mq8&ICWsaZ' );
define( 'AUTH_SALT',        'a4zjG[3O}QHu$6rHSy`?NQ?=@?sD&O/!qLXj![I&p[p:x;6pO6Io/Fh;|9>guOmV' );
define( 'SECURE_AUTH_SALT', 'y+h+;:#1pV`,@5vJcRdpTKJ{rMu>dc1KfMKsD0N(hO)-r_5{+aTKM)@`UeYhT1eQ' );
define( 'LOGGED_IN_SALT',   ')v@1u3npi)inznvQU_(*SC3|Bl24u5!ez3tim%KRAwen 02+gP3u`{ZRi7PU)<s.' );
define( 'NONCE_SALT',       'v4!s  ~;On A@`}ZL2nZTcez<Ym1Ofm2XeWBqc9-9 8X&Ndw+Qs7kH,+91`qYE/j' );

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
