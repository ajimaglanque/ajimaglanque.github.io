<?php
define('WP_CACHE', true); // Added by SpeedyCache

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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'ajix10mx_wp467' );

/** Database username */
define( 'DB_USER', 'ajix10mx_wp467' );

/** Database password */
define( 'DB_PASSWORD', 'py6S4(8-u2' );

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
define( 'AUTH_KEY',         'c7zpanvhrutfsl7knha4hr2ognz3dii8qj4sepem06u2vulucvgc7ni2yzhbbiux' );
define( 'SECURE_AUTH_KEY',  'jljyktopjrergjl7wqeepef8sj6hwpaahex912g3xp3skpbsy37x5awka3vlps0c' );
define( 'LOGGED_IN_KEY',    '2ohvmmdtmfbfubakec9nq1iwdhuuc06wnxnota7azvbzqwgdxqstd6ra9thbaymr' );
define( 'NONCE_KEY',        'ioilz67s0mtepmb9htewlifnhukooawmyqupxlge2t56iyxyrddtsdbhwxuk6t3e' );
define( 'AUTH_SALT',        'aleffjg9zy4934leafgv0czyzhltq72hwx6tzprk24eaiynilfmimwdishregjsj' );
define( 'SECURE_AUTH_SALT', 'xuw0j6tcgabo4yzpixk3ytq6ahwmjceutev0yrgpsqi1ifgrhrpga6nva8a9qd8e' );
define( 'LOGGED_IN_SALT',   'ikdyfoaqy61qjanmqs6acftnpf77ggjteesxq0f1oezbfx7jgx8aqxhrmvhvpg7o' );
define( 'NONCE_SALT',       'wlfuy6pzxc995von2faupihvv7ap3xeef43vlxb3ureeoeotrqqv5jb9oyziqo0w' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpck_';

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */

define('DISALLOW_FILE_EDIT', true);

define('CONCATENATE_SCRIPTS', false);

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
