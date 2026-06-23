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
define( 'DB_NAME', 'db_yayasan' );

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
define( 'AUTH_KEY',         '8NFJLYB>oU[7y=w_*[V+~Hz`dR!i3IA|Js,D4OHng/Bl]iCE^$$OlP&r=`*oOFjq' );
define( 'SECURE_AUTH_KEY',  'y4TPF&HQH9&=h60QWA.bZ&dsve%gvG>9iKf:R*P,>{n_,(|`CDiF55%&mgA=&KB*' );
define( 'LOGGED_IN_KEY',    '{^Ns^253 r+VwTr +yJBO?c_e |0^%rGRxCxN@?:_1=XSQ~,C[KbzT~U28,vB8=a' );
define( 'NONCE_KEY',        '(q5IRJ#opZyZYD~ln(b5$MRwvn^}i6<063`tENdEC-o<m{/|/,hf^,(PZZ$ EoEv' );
define( 'AUTH_SALT',        '0;>|^x&V6@g.a=NW 2M+uNrvE{A-0cgsgy,*7M[:Ek*0V4GZ%lE)j)eBuLFMka[l' );
define( 'SECURE_AUTH_SALT', 'jecl/[hYlqXuh%.6kQ;d,xVrwM@D}i]J[unX8O{Q/1b6XUrc*i4&&zO*)Y)zD}D1' );
define( 'LOGGED_IN_SALT',   '}L |X4$Yo[f)^le8LPsI%A0G=b?Kb@?~V//,w,-+8AIk-&a~_m1<tf$!t|exd=1%' );
define( 'NONCE_SALT',       '`f}X4EEZhYtBP35ZS%,+6T=ac]CE%}zDVDb~WyMQd:&p3:8X)t0&OW0dDm1!=P7*' );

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
