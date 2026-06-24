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
define( 'DB_NAME', 'atc' );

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
define( 'AUTH_KEY',         'Yo(:6*>fCD9=+`brHSzoRQ=cD^=#9f{D:&65^ ]BE! ~EcjfOAc0-;/;(H:wh4#g' );
define( 'SECURE_AUTH_KEY',  'P0=~4K;:?J=Dq~!0e{Y9F>T?5Im?f>^g3O *nhHVV7p9vG.Es,nCjN=(+`lE xbH' );
define( 'LOGGED_IN_KEY',    '5!4sk/Be4EHE$I!pgM-hU5^wLLP}@R$NMC^|H=c}q`+,?4z]MS:Fv3?zm4Rs~%^,' );
define( 'NONCE_KEY',        ']lsqT>FD[eJ3$zAFiO{PoU|/],I;:[jp,wem$mRkkQe[ju?)z,Kn,)Vm6A*Xf?DJ' );
define( 'AUTH_SALT',        '6GBp{bKnv U;/5/6S+!.q}DZirL@~#k{c|+*;b|vMqux[Id}*ZywbCK4dV_j-=Jg' );
define( 'SECURE_AUTH_SALT', 'Kf{In/|  Dy=(vBvhOiJ;Ge6dq7.gxu912xYlKVXImhvyEH8i+SVm&@.l._>}dyM' );
define( 'LOGGED_IN_SALT',   ')&}EE3ESw9BD6*hZNe,h^MikOzo={p )*p:6VLK6{(6q}m9*;?TNer},QZ^|hg4J' );
define( 'NONCE_SALT',       'SQ8M|J=>9v!FZR >)j&hPsz|]  PW]F0jrCk7I,XQULq/D-wx1fDr]i|ulQiK}bm' );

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
