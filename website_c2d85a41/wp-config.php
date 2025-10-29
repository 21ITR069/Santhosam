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
define('DB_NAME', 'parentc3_WPEJM');

/** Database username */
define('DB_USER', 'parentc3_WPEJM');

/** Database password */
define('DB_PASSWORD', 'Xj9jgWgAHo#ak*io[');

/** Database hostname */
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define('AUTH_KEY', '93c3b5f23eb234fe76c674634732fbc0a687a948bd4c27fc3bc1fbc3345e2fb8');
define('SECURE_AUTH_KEY', 'e1f7d509d6b4ae25c17969157a2af76d16c90957400b65146f05b56f2a643aab');
define('LOGGED_IN_KEY', '90a3b30a04e9bf54ab301c4d10070b8166a2f556f92efb03bc0f506aa15bab1d');
define('NONCE_KEY', '97b709041a37fe247ac4c7ab608b7e446ba7aa46dfc92fa3f444e05f598bd35a');
define('AUTH_SALT', 'c3472612272458442702de2919c4f632da9046e72e4fd949ce5396a52744ed3c');
define('SECURE_AUTH_SALT', 'd9540b75d12fb05b1041ca5cedecb666b176e36e01203b512b07b73bd2a303cd');
define('LOGGED_IN_SALT', '325d3d923c4e84929688608e85f909b779d55e7f814b553b66e2d9686ab1f292');
define('NONCE_SALT', '2c03db0033da396047c882965702d2249e10c53d13d23f37b2586e05ab45fe6a');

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
$table_prefix = 'Qx3_';
define('WP_CRON_LOCK_TIMEOUT', 120);
define('AUTOSAVE_INTERVAL', 300);
define('WP_POST_REVISIONS', 20);
define('EMPTY_TRASH_DAYS', 7);
define('WP_AUTO_UPDATE_CORE', true);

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
