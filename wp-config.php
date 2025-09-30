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
define( 'DB_NAME', 'db_pwi' );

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
define( 'AUTH_KEY',         'FB{vu`M_/{C6r0hQ6I7m2u@mvb4pc-<YBVyF^lD!XANf<!z]C7FC`.Fi)jktc_Z:' );
define( 'SECURE_AUTH_KEY',  'I$d_-r0abfHL^V2|*]4To!_>/KC`on%bBy;5:#!$3rO)NVEmV$KQK?gg/FzsVSU5' );
define( 'LOGGED_IN_KEY',    '`=yW@)hliFEu:.h3N-5g}L#E%>];=QR!x4uR~M8R7oBi]AfoufHQX)0)RbeA.Aqb' );
define( 'NONCE_KEY',        '~~_~=.8bj#@FLf552X;&ue(GD+>yS[ uQmBin{Xv[Df3n%/2M=O*L@4*3G`$BGfS' );
define( 'AUTH_SALT',        '9(:x]D0wIGo*JMMeHI}@7cK[`IRw;?/Q8|,<_6A~Ycn8dY3}EJ!<qb3woTnvj*Tt' );
define( 'SECURE_AUTH_SALT', 'A].?V#oU/jG&;sNS@VJs_,VE |;w8BzYovNx{`xMPV|/!qiUk9Wu$T4l|y*6,Pa~' );
define( 'LOGGED_IN_SALT',   '8)!jRw!q*R[Hme9Us48XyU|6]8g~IUSRq(`k`Ar%4Q gRxSS#OPX5H2=^}*M):1z' );
define( 'NONCE_SALT',       '`S2%6Hr}PcsedUq^,88%@|Js/o$?6qAss,*a%3k^k[3V3{!=OHMn-J|[f #Fj4if' );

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
