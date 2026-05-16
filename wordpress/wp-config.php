<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'wordpressdb' );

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
define( 'AUTH_KEY',         ' ec[:=z^b<Ai=<w%!{/]^z2|EfWR~Et*OxF~lP$`G+#0-4_lUf~U<;b!VS+1uy!?' );
define( 'SECURE_AUTH_KEY',  ',TaUgl]j{B^7;ODG}Y7Kj&0fX;FUy?8c+(,z0sinfEl?3nqgG$n2p3[Db`!:FQ,%' );
define( 'LOGGED_IN_KEY',    'Umrhb$DD<97+sL^1+qj#-!6t0Zu=M:rqOY>V3oc,o@jU|GiJRLVBWf_[IrYen+e`' );
define( 'NONCE_KEY',        'P^x)K|t 3`NCa|b;IvqS5239PqwIcbjh3}r[OrtGN}xX.TXVe&J1,%HbfQ7pw1QX' );
define( 'AUTH_SALT',        'yEk5S_C?3Fz)kJ:mAOcBC&LUK#1|CJML2 f]f%HIdfY7Q[N(^TpAv|`z[kQUp:3,' );
define( 'SECURE_AUTH_SALT', 'Pnm|MnlaMRpZh_~_SY{qz]j:RX;cS*(_WCr:XZ+@GE5 #I2c~)ngIDV&.<We`e$c' );
define( 'LOGGED_IN_SALT',   '8(PYd;~%b 5hdaG?.souusg~-*3FUSC|GEJ<tb{i$h/<?<2E@5nRrA(XWs8mrN^Y' );
define( 'NONCE_SALT',       'v3{9L_^G7:Wn>S<G0-N(459p4%ZsKN.WkM:Xc2,2i:{.sJA-h<dG(fsT%[PtaAzW' );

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
