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
define( 'DB_NAME', 'formagi' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'h=+J>Wwa9M2#j~q.1BI2<..gvri}i9l%KHizj4LGYQh;q-0_{#KPLu 3Vp*dDp(,' );
define( 'SECURE_AUTH_KEY',  'f0mwv:/*fgf]+w1Nrl)(@r-a5]xS,+V)YC|+^ H|G+} zuY_5{@WH_bypL2fZ^QV' );
define( 'LOGGED_IN_KEY',    '&X/8/:cK ]V_Pk~yy4pi6d)OU.!sP<{Q&nd8c*]A8674[$&WFmE5x$BQl6H-wZW~' );
define( 'NONCE_KEY',        'q^Q=Wx;sR#~lYDg3(e#Ioee`wQnV:]%_8nL=,D9:ma5DtF%YG`!=^ZknhfSYDTm|' );
define( 'AUTH_SALT',        'Gv<@~eH[2,|s99K _ByY EU2uXbyfTPiw=A!f3v- =U#K^TEI+|@V5lQdBRiE5]e' );
define( 'SECURE_AUTH_SALT', '6a`-%DRm%@RNL1g-S`Q)(;gl-8*jc{speF/Xy;@_zup o<ji*BR=*XhT9N2W/@Rz' );
define( 'LOGGED_IN_SALT',   ',&x.0< ^&i>w9V{VE+6$;+)!rW-P`M,v<n0sSgotIx{EOR7S`/>J=eup7DQQ-,r3' );
define( 'NONCE_SALT',       '0S&u:]Rp}<,b^$A|S8#n9jur/G%e7L0s:6?bgkgq:CR9|T<@e<{cH<$K1j$dHIMk' );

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
