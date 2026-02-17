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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         '>?9$:v&,-BBS.~EH`V$N8.>2U.v{Cg5chr8`aqvArfH>NS;FdIsUWq`q40z).Bnp' );
define( 'SECURE_AUTH_KEY',  'i<t&$_1N8:SWdUX8YFhrR5>|Hp))Zaj9RI(B#pXKG@+7M7qIDS4$v Pg3~t`tWm@' );
define( 'LOGGED_IN_KEY',    'ngY.f<C*<V)ag) +15Wlmud!qf>@]xnU+;J$W]~?&)UTaet<ACw/ @9Y1GHVo*ev' );
define( 'NONCE_KEY',        'xDt8+niVlT8EeZEik2m,aMQ{;9!Qw79U A% 1k*WMy(#F<dJ<s@c6x&e_T8`X(%S' );
define( 'AUTH_SALT',        'tzqiWuDH8ti*pl^VFwLvz,e@X_RlZZ6p>~se5s?gk8F~Wum58rEC=@GpKXpsIT&l' );
define( 'SECURE_AUTH_SALT', 'L-0Gp@vs/>}##Fk5EparK6Q5;ZuwV*L&:}q?8Lf8vpq2SXPJ[J7|.~rw>YbPJ{I{' );
define( 'LOGGED_IN_SALT',   'h`xP-!jcxotH{7LU@~)Bz}%U$Cq&-d_PDt]b!SM2-qSWIQ@2[!.0+m5l]aFvd{uJ' );
define( 'NONCE_SALT',       'WTSlFr,agb1~W%y`()SRZM:-|~*7rhN8[iee/PdGP$LM5Z?wbeQ%v%p(;2aYfox-' );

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
