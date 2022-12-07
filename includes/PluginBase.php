<?php

namespace GSWPTS\includes;

use GSWPTS\includes\classes\DbTables;
use GSWPTS\includes\classes\ClassSortcode;
use GSWPTS\includes\classes\controller\AdminMenus;
use GSWPTS\includes\classes\controller\AjaxHandler;
use GSWPTS\includes\classes\EnqueueFiles;
use GSWPTS\includes\classes\GlobalClass;
use GSWPTS\includes\classes\Hooks;
use GSWPTS\includes\classes\SettingsApi;

defined('ABSPATH') || wp_die(__('You can\'t access this page', 'sheetstowptable'));

class PluginBase {
    public function __construct() {
        $this->global_functions();
        $this->includes();
        $this->includesFunctions();

        add_action( 'wp_initialize_site', [ $this, 'on_create_site' ] );
        add_filter( 'wpmu_drop_tables', [ $this, 'on_delete_site' ] );
    }

    public function on_create_site($site) {
        if ( is_plugin_active_for_network( 'sheets-to-wp-table-live-sync/sheets-to-wp-table-live-sync.php' ) ) {
            $db = new DbTables();

            switch_to_blog( (int) $site->blog_id );
            $db->create_tables();
            $db->create_tabs();
            restore_current_blog();
        }
    }

    public function on_delete_site( $tables ) {
        global $wpdb;
        $tables['gswpts_tables'] = $wpdb->prefix . 'gswpts_tables';
        $tables['gswpts_tabs'] = $wpdb->prefix . 'gswpts_tabs';
        return $tables;
    }

    public function global_functions() {
        global $gswpts;
        $gswpts = new GlobalClass();
    }

    public function includes() {
        new EnqueueFiles();
        new AdminMenus();
        new AjaxHandler();
        new ClassSortcode();
        new SettingsApi();
        new Hooks();
    }

    public function includesFunctions() {
        require_once GSWPTS_BASE_PATH . 'includes/functions/tab_functions.php';

        global $gswptsTabFunctions;

        $gswptsTabFunctions = new \TabFunctions();
    }
}