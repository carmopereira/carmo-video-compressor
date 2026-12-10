<?php

declare(strict_types=1);

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

// Removing the plugin's own table on uninstall is the intended schema change; there is nothing to cache.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
$wpdb->query($wpdb->prepare('DROP TABLE IF EXISTS %i', $wpdb->prefix . 'cvc_jobs'));

$upload_dir = wp_upload_dir();
$base_dir   = trailingslashit($upload_dir['basedir']) . 'carmo-video-compressor';

if (is_dir($base_dir)) {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    global $wp_filesystem;

    if (WP_Filesystem() && $wp_filesystem) {
        $wp_filesystem->delete($base_dir, true, 'd');
    }
}
