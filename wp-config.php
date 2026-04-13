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
define('WP_CACHE', true);
define( 'WPCACHEHOME', 'C:\xampp\htdocs\portfolio\wp-content\plugins\wp-super-cache/' );
define( 'DB_NAME', 'nguyen_dinh_long_db' );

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
define( 'AUTH_KEY',         'B5xo/&Yu$Zn{TISUjfAMCj59R?WiRj1E|3pt>E)p>Po]2; GL31acq1N*XyB(E<z' );
define( 'SECURE_AUTH_KEY',  'TXzHoF5U?B[jNd9>@/k,1aAT39Cqp},tz:3tC!Pb7I(Tp(q@UDaAxU g@+Gi<3 p' );
define( 'LOGGED_IN_KEY',    'cR|L6[mCQBnTDrf& f9,W9]B+Fn~-7(8t`+6mUEqdnIY$;q@Ay([Q?/.Ibl#9Q9D' );
define( 'NONCE_KEY',        'wEPmq4k9P%+y[=%^SO6)o!7*T~@%[(`Ah*Ni+!x52j^VQW*uoHfmEf[}|#3^|&$9' );
define( 'AUTH_SALT',        'YCZ!Dk&E,v0Wj=*8_lS#vBdFzPG}!c] [sEAczmJwB7f1Ic=^Ng$WZJ-X@UeySS{' );
define( 'SECURE_AUTH_SALT', 'q,i(NAx/H2.ME1J=K[-97^w}|%37IkesBj)91PWuI%EV1gGc0nE4gkEf#+SS4M7Y' );
define( 'LOGGED_IN_SALT',   '0eLTw[t-Ds1nTN:1KC/vB,_J}zhHq93{0 Xe!0SMZWP)X 4ednUec~5X|>t2m]-C' );
define( 'NONCE_SALT',       'ysn-E%Lx5sg}[#X_URZrI]Z_#<Qd/7mE*6MsL#67dwaxXVyB!V&5xb%IYk%e7h{W' );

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
