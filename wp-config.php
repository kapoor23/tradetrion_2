<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u375766309_G6ldv' );

/** Database username */
define( 'DB_USER', 'u375766309_AqLFQ' );

/** Database password */
define( 'DB_PASSWORD', 'D4lZNk5l1G' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'Ynu=RUX1vqcwN=-U<P[A7ll&Fd-RLq/sFPw&.9H`tpt#ar?;]2e=Cs}Gz}`M/|+/' );
define( 'SECURE_AUTH_KEY',   '<Pty4;)bEX8S:^.?Y!FeoXL/p`TGqn6RUT2GyfNRdV;yB2[r:DqMYcj@FtTZ[;$l' );
define( 'LOGGED_IN_KEY',     'aSdj4Fv(sF|KhJv;tzPKp1ERvW9uf,r%NT+=v2shDQhmZM[G=C,l <L!F+{n!;d)' );
define( 'NONCE_KEY',         'u< 64<F/-*FR+if[nn*;P$<PKEs:H7Bmwg%.2]{MJnRe-?O_L&g?xN?MmU$BD.}<' );
define( 'AUTH_SALT',         '+y:diJ?@8g#L4.FwTb/ =HDMD6Z+MUN;2P2e8}qMFAt5zBMjy6Ic#Rabe~:NCX6/' );
define( 'SECURE_AUTH_SALT',  'U/N7o;[k9h=X)w94EyApsj/+rZ_*J3MgpX^=e3nTS>MND<{oRo G7m>%#OR?(?qN' );
define( 'LOGGED_IN_SALT',    'Itx]|tU{3([Q@[LSWUD2o[hBal>$UQ1^PaK;EOv;n[~;1@*wg|% LI_TWL2qDC-]' );
define( 'NONCE_SALT',        'o@FUvAvK8X_UCD8.o}}+52Itma4[Q`q~4u<#;:!4.3s0osp1M=QwL$@RsL<Wy$gX' );
define( 'WP_CACHE_KEY_SALT', 'hsbFCPdzD48?m`E)zIdmy25UW-1lzZFR7MY?e]nEcryWTYe?rcH2T^jkXWmx5v|p' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '7363be0b235eb1397a286305c385b81a' );
define( 'WP_AUTO_UPDATE_CORE', true );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
