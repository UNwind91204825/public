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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'bAb)Rr76}!:rlW/8Ui)Nf,tFh[8mc]KL?k~6Xt/~5&3xymu<tx?nM?H9Y-A-fcKD' );
define( 'SECURE_AUTH_KEY',   'TI~9eaEy!z~D{KvXkh*gD8r_Wv+w2yv;_vC`QEFp@Tr)(^~n:27|wH8B~/=:UNu/' );
define( 'LOGGED_IN_KEY',     '^|$@sC tGgp}9xD)$JE~[{:tc0X)<Gb1WB[h~Y%Q^SMOu9!Up#Jcd[;G^WV5 09f' );
define( 'NONCE_KEY',         '$w{b)x2W`(I~jO*ZRk!bx<~pbw`?5BD`fPaSY^&zc`BKqB=w4[g)beCIpq?sq?te' );
define( 'AUTH_SALT',         '%$<QO#rq#C<$<8k[{Hv/Lx+2,ssu/8D%Fg|9p81-F!pTu5R#p8i[y%Ti,4#vjN$8' );
define( 'SECURE_AUTH_SALT',  'o1z2XW23Sy:kup#jIo)ks?Qj!W~!qF7o+(T6ms:*X5Yxh%L|y$-b#&STV+t+>(q2' );
define( 'LOGGED_IN_SALT',    ',xXKLsCt ,n#Y@TLQepFt^2#7n/xeG$$wSKGV^52&C}a< BR7(I.7Iif~{uvAa&r' );
define( 'NONCE_SALT',        '#(.egy<-Gv0U{F#8L#Zz)QwD1=!zkz[-dIyo_/]-6!e/j9XbcEYFC |V$wb@B7yg' );
define( 'WP_CACHE_KEY_SALT', '}OrPG7FUoR66Y)W{beuH80jE;V_9O.cv3O4wjC}80b2@aVK;J8[<.Rkr`(%pU _S' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
