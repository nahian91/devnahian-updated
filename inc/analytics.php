<?php
/**
 * High-Accuracy Cache-Proof Post & Page/CPT Analytics (v20) - Main Loader
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

define( 'DNTH_ANALYTICS_CACHE_KEY', 'dnth_admin_post_analytics_v20' );
define( 'DNTH_AUTO_INDEX_CRON_HOOK', 'dnth_auto_index_audit_cron_event' );
define( 'DNTH_ANALYTICS_DIR', trailingslashit( dirname( __FILE__ ) ) . 'analytics/' );

// Core tracking, cron & REST API handlers.
require_once DNTH_ANALYTICS_DIR . 'tracker-and-cron.php';

// Data aggregation, SQL queries & scoring helpers.
require_once DNTH_ANALYTICS_DIR . 'data-queries.php';

// Reusable UI component renderers.
require_once DNTH_ANALYTICS_DIR . 'render-helpers.php';

// Admin dashboard styles & main tab router.
require_once DNTH_ANALYTICS_DIR . 'admin-styles.php';
require_once DNTH_ANALYTICS_DIR . 'admin-page.php';