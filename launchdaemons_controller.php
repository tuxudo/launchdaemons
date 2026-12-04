<?php
/**
 * launchdaemons module class
 *
 * @package munkireport
 * @author tuxudo
 **/
class Launchdaemons_controller extends Module_controller
{
    /*** Protect methods with auth! ****/
    public function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }

    /**
    * Default method
    *
    * @author AvB
    **/
    public function index()
    {
        echo "You've loaded the launchdaemons module!";
    }

    /**
     * Get data for scroll widget
     *
     * @return void
     * @author tuxudo
     **/
    public function get_scroll_widget($column)
    {
        // Sanitize input - fix regex pattern
        $column = preg_replace("/[^A-Za-z0-9_\-]+/", '', $column);
        
        // Whitelist allowed columns to prevent column injection
        $allowed_columns = [
            'name', 'label', 'program', 'program_arguments', 'run_at_load', 
            'keep_alive', 'on_demand', 'start_on_mount', 'watch_paths', 
            'queue_directories', 'start_interval', 'start_calendar_interval',
            'machine_services', 'launch_only_once'
        ];
        
        if (empty($column) || !in_array($column, $allowed_columns)) {
            jsonView([]);
            return;
        }

        // Safe to use column name since it's whitelisted
        $sql = "SELECT COUNT(CASE WHEN `$column` <> '' AND `$column` IS NOT NULL THEN 1 END) AS count, `$column` 
                FROM launchdaemons
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                AND `$column` <> '' AND `$column` IS NOT NULL 
                GROUP BY `$column`
                ORDER BY count DESC";

        $queryobj = new Launchdaemons_model;
        jsonView($queryobj->query($sql));
    }

    /**
    * Retrieve data in json format
    *
    * @return void
    * @author tuxudo
    **/
    public function get_tab_data($serial_number = '')
    {
        // Sanitize input - fix regex pattern and validate
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]+/", '', $serial_number);
        
        if (empty($serial_number)) {
            jsonView([]);
            return;
        }

        // Use parameterized query to prevent SQL injection
        $sql = "SELECT *
                FROM launchdaemons 
                WHERE serial_number = ?";
        
        $queryobj = new Launchdaemons_model;
        jsonView($queryobj->query($sql, [$serial_number]));
    }
} // END class Launchdaemon_controller
