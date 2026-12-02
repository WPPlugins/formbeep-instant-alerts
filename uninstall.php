<?php
/**
 * FormBeep Uninstall
 *
 * This file is executed when the plugin is deleted from WordPress.
 * It removes all plugin data from the database.
 *
 * @package FormBeep
 * @since 1.0.0
 */

// Exit if not called from WordPress uninstall process
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete the API key option
delete_option('formbeep_api_key');

// For multisite installations, delete from all sites
if (is_multisite()) {
    $formbeep_sites = get_sites(array('fields' => 'ids', 'number' => 0));

    foreach ($formbeep_sites as $formbeep_site_id) {
        switch_to_blog($formbeep_site_id);
        delete_option('formbeep_api_key');
        restore_current_blog();
    }
}
