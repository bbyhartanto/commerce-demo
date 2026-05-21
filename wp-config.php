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
define( 'DB_NAME', 'exaltroots' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',         'HrcapqXH<c8t,lLGoYsFF6+N})pY`|wnR6`AzahE*92h*Ih2m3vIQ2@ZR1UnFpMn' );
define( 'SECURE_AUTH_KEY',  '3|vPMp7RVy/[dXs!e!/6+U} :$Y5?N48XRm^EFi/EzKvDbu`P?!j99kT $9b(Yo}' );
define( 'LOGGED_IN_KEY',    'nUbtd9q,w%m3W*.{7K7X[+VW W_#|i5{iSwp4r32j~}&VWjIu<Yz;UAkRa@!xS=B' );
define( 'NONCE_KEY',        '(yv3qRGt*:DD1?N`Lyh]4UKQN^k~op7FC53[SG@Y@*^bFf}E7I1}N`h!,=z`?Z%[' );
define( 'AUTH_SALT',        '3^%mJ[YQ1kw=~~L2vibEef8#g@I>J3;r]/w?-X(ZEV?T_|P=|Vf[0iBJ:Jv^iw?T' );
define( 'SECURE_AUTH_SALT', '23;UTRSId?(uJ5u%H.V({]}r)JNcEjMFO!7:^:=8dVoj~OH!$0x}B N7M8NjE}l{' );
define( 'LOGGED_IN_SALT',   'V@br!v^3tIV3VogX^)pF&_4f@;1aC0~O==8{?lcyxZ]mWp._;lUUD7CQ:%XU@G*a' );
define( 'NONCE_SALT',       'R&nA&M/lp8h~bEuP$gC KF9gFBHsB3*5]}fRR9=v.U3:B3rR &{PN6n$G5QJEwX<' );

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
define( 'WP_DEBUG', true );

/* Add any custom values between this line and the "stop editing" line. */

/** Skip FTP prompt, write directly to the filesystem (local dev only) */
define( 'FS_METHOD', 'direct' );



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
