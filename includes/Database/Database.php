<?php 

namespace WPCFP\Database;

class Database {
    const WPCFL_DB_FIELD_TEXT = "text";
    const WPCFL_DB_FIELD_LONGTEXT = "LONGTEXT";

    const WPCFL_DB_FIELD_TEXT_DEFAULT = "Add content";

    public function create( $name, $fields ) {
        global $wpdb;
        $table_name = $wpdb->prefix . $name;
        $charset_collate = $wpdb->get_charset_collate();

        $table_fields = "";

        foreach( $fields as $field => $type ) {
            $table_fields .= $field . ' ' . $type . ' NOT NULL ' . ', ';
        }

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            $table_fields
            PRIMARY KEY (id)
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );
    }

    public function insert( $name, $fields ) {
        global $wpdb;
        $table_name = $wpdb->prefix . $name;

        $table_fields = array();
        $table_fields_type = array();

        foreach( $fields as $field => $value ) {
            $table_fields[$field] = $value;
            $table_fields_type[] = '%s';
        }

       $query = $wpdb->insert(
            $table_name,
            $table_fields,
            $table_fields_type
        );

        $message = "";

        if( $query ) {
            $message = "Inserted successfully!";
        } else {
            $message = "Insertion error!";
        }

        return $message;
    }

    public function update( $name, $fields, $fields_where ) {
        global $wpdb;
        $table_name = $wpdb->prefix . $name;

        $table_fields = array();
        $table_fields_type = array();

        foreach( $fields as $field => $value ) {
            $table_fields[$field] = $value;
            $table_fields_type[] = '%s';
        }

        $where_condition = array();
        $where_condition['id'] = $fields_where['id'];
        $where_formats = array(
            '%d',
        );

        $query = $wpdb->update(
            $table_name,
            $table_fields,
            $where_condition,
            $table_fields_type,
            $where_formats
        );

        $message = "";

        if( $query ) {
            $message = "Form updated successfully!";
        } else {
            $message = "Form update error!";
        }

        return $message;
    }

    public function get( $name, $where=array() ) {
        global $wpdb;
        $table_name = $wpdb->prefix . $name;

        $where_data = "";

        if( $where ) {
            $where_data = "WHERE ";

            foreach( $where as $key => $value ) {
                $where_data .= $key . '=' . $value;
            }
        }

        $sql = "SELECT * FROM {$table_name} $where_data";

        $results = $wpdb->get_results( $sql );

        return $results;
    }
}