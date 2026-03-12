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
define( 'AUTH_KEY',          'o`+dgSdk}03|gm(>Oz?To%WYkE)S]ikc_Y%rIZ^ -<*u)?;>) .D][r5*FkJpih[' );
define( 'SECURE_AUTH_KEY',   'KjWP]9ld 36BAF&cfTsQtR>e=%,)r4m?f$3si#r!}-3tFVA4^KJjDu{:wmR.0HR9' );
define( 'LOGGED_IN_KEY',     'b(+E$^H?k;6OM_8vJv:J.1_ux4@W9+G2!yTowFps,}Xy[{J5y1}n]suDl:i<8,CK' );
define( 'NONCE_KEY',         '`1gJ3y-Ro(uKNu(L14P@n!T) gG#Pjwa~Efeh#^O*T~|~uNV3?%Andb~v8(lh$jq' );
define( 'AUTH_SALT',         'g>^xCg~>:<s0ZerVXreF65x+v#+av H*,097@076s6pcVf-n5m&F3,/ gHm8MW6C' );
define( 'SECURE_AUTH_SALT',  '+3S&i[AS>Uz:O-@HJa9 ztq|h5itceSuH}cpi#c[lWQ)Ouu`Ini.//(xYlsA&3PY' );
define( 'LOGGED_IN_SALT',    'ahz#Mhk1c~i+:NiQG%^sF:drJ{6`VWr;C|<m)}|p8;l-z1IR!9ItWI,9@n[X+<e<' );
define( 'NONCE_SALT',        'Vs>6]Llm@&5;CK53%F`B5GR*K@X1>#!/)gD}*C2V)R)Vu!JGZLwhLB^cLGzZZSU-' );
define( 'WP_CACHE_KEY_SALT', 'pAgDS^iKBA+zkyacW:p(CC^kXeeK[QCz#4k*CqD0c>(xn?@1R4XQ!I*cUnB2]nA/' );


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
