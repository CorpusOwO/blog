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
define( 'DB_NAME', 'blog' );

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
define( 'AUTH_KEY',         '|:0sRHS8y1DD61X!q>/%k7Q=dK-88hc-`jJl!3Y?X}/fhJ>OmynHCJA$Xx;RMa+>' );
define( 'SECURE_AUTH_KEY',  'j;VaOFXYBIEey<]hqgrEKUEh8 dAou4b!u,_ 56eE+6e:r$6$I?K@GGD20{,6&r#' );
define( 'LOGGED_IN_KEY',    '+7F9r-|SH&N/$fS!Ps+wvxg$-{2DF+ti:CFT`1(GGi?y]kS~7vB`9E>K}BfM;<-Y' );
define( 'NONCE_KEY',        'o4FA|C4O0NpwXE03f}~W#Fin@V;nGO#Jf?sNiP~dc)CHqR1udq]r>y*<!4j|Mo4@' );
define( 'AUTH_SALT',        'jAkco[(0Nqc-Po,%NNn:OLF_0+jTXtI(!#`QRbN4-7,CSi~|DX_@*NV~5W#3POUJ' );
define( 'SECURE_AUTH_SALT', '7*9Ph9~j91#p$gcSCO,kZWgZg/HYhm_.,$T@z:mL{!cFbSYdFe75@hpBa7)]W<V]' );
define( 'LOGGED_IN_SALT',   ' <gJA)c/A1zBliNbqQ=+y[@QI<I2<@ayeu|RHb_}Bs-=AHK`&$jNc^3Uj#ewjS;_' );
define( 'NONCE_SALT',       '&ZzrkkbBQJob-!fjf#h)C<u!|JC_y$Cf5.lR5> W{l_V9ZGBfn0VgNaf|}~605.i' );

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
