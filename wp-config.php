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
define( 'DB_NAME', 'opss' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1:3307' );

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
define( 'AUTH_KEY',         'gX!=41a:->GA$Rhx8X~/#JMsFWS]2Z>mH&I*C{_{~[,25A>/(gtuuVI3~FW8d9RB' );
define( 'SECURE_AUTH_KEY',  ',xigSYO^%$tXuz3jQ>g+fUDj*0Dz+_[Rdun[g5]qnsS(b(`M@W>aP$h46-c_[bcU' );
define( 'LOGGED_IN_KEY',    'N+utXD37=,($)IB{)(f.d@^n.)RV5n!4bE 3}jvQ!W8u8$MWd_JPz{[xreu[N3rm' );
define( 'NONCE_KEY',        ' ~V z39HOH12k(w,)w!]<9!wtB+KLL=k)cY>1,&Mkgm(Uo%]Q<a)uEaar5XVLpLJ' );
define( 'AUTH_SALT',        '/+hb.X[)nGjN3[bnNj}13dj]a|URAO1KtE+6n{hs,!6laY=lR}S~|Pv<sLJwECZQ' );
define( 'SECURE_AUTH_SALT', '*6UNhjFem+[n*Zgcd#~k+@+^b{KgS<[13)44)U2PVp}+T}&owMda8#C:_bG@3@ X' );
define( 'LOGGED_IN_SALT',   '^,!0-,CAc2,5}q;!`7S}}Ne?&q6,He)U|N(IBc<dAOC}?&3ecgCY3NUyw[=!} be' );
define( 'NONCE_SALT',       '90$tUZ,E9 #LQ71X_:NZ?mT0pJuGZ_wpd%J#wsogLHFWPdUkZS}mFf <6RFbDAbR' );

define('WP_MEMORY_LIMIT', '512M');
define('WP_MAX_MEMORY_LIMIT', '1024M');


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
