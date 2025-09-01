<?php
/**
 * Manual database update script for CTF Challenges plugin
 * Run this once to add the missing page_url column
 */

// WordPress environment
require_once('../../../wp-config.php');

global $wpdb;

// Add page_url column to categories table
$table_categories = $wpdb->prefix . 'ctf_categories';

// Check if column exists
$column_exists = $wpdb->get_results("SHOW COLUMNS FROM $table_categories LIKE 'page_url'");

if (empty($column_exists)) {
    $result = $wpdb->query("ALTER TABLE $table_categories ADD COLUMN page_url varchar(500) AFTER icon");
    
    if ($result === false) {
        echo "Error adding page_url column: " . $wpdb->last_error . "\n";
    } else {
        echo "Successfully added page_url column to categories table!\n";
    }
} else {
    echo "page_url column already exists in categories table.\n";
}

// Show current table structure
echo "\nCurrent categories table structure:\n";
$columns = $wpdb->get_results("SHOW COLUMNS FROM $table_categories");
foreach ($columns as $column) {
    echo "- " . $column->Field . " (" . $column->Type . ")\n";
}

echo "\nDatabase update complete!\n";
?>
