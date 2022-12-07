<?php

namespace GSWPTS\includes\classes;

defined('ABSPATH') || wp_die(__('You can\'t access this page', 'sheetstowptable'));

final class DbTables {

    public function __construct( $network_wide = 0 ) {
        $this->activation( $network_wide );
    }

    public function create_tables() {
        global $wpdb;

        $collate = $wpdb->get_charset_collate();
        $table   = $wpdb->prefix . 'gswpts_tables';

        $sql = "CREATE TABLE IF NOT EXISTS " . $table . " (
            `id` INT(255) NOT NULL AUTO_INCREMENT,
            `table_name` VARCHAR(255) DEFAULT NULL,
            `source_url` LONGTEXT,
            `source_type` VARCHAR(255),
            `table_settings` LONGTEXT,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB " . $collate . "";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );
    }

    public function create_tabs() {
        global $wpdb;
        $collate = $wpdb->get_charset_collate();
        $table   = $wpdb->prefix . 'gswpts_tabs';

        $sql = "CREATE TABLE IF NOT EXISTS " . $table . " (
            `id` INT(255) NOT NULL AUTO_INCREMENT,
            `tab_name` VARCHAR(255) NOT NULL,
            `show_name` BOOLEAN,
            `reverse_mode` BOOLEAN,
            `tab_settings` LONGTEXT NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB " . $collate . "";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );
    }

    public function activation( $network_wide ) {
        global $wpdb;
        if ( is_multisite() && $network_wide ) {
            $blog_ids = $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" );
            foreach ( $blog_ids as $blog_id ) {
                switch_to_blog( $blog_id );
                $this->create_tables();
                $this->create_tabs();
                restore_current_blog();
            }
        } else {
            $this->create_tables();
            $this->create_tabs();
        }
    }
}