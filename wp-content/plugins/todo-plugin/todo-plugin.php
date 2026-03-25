<?php
/**
 * Plugin Name: Todo Plugin
 * Description: A simple OOP todo plugin.
 * Version: 1.0.0
 * Author: Christoffer
 */

if (!defined('ABSPATH')) {
    exit;
}

define('TODO_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('TODO_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once TODO_PLUGIN_PATH . 'includes/class-activator.php';
require_once TODO_PLUGIN_PATH . 'includes/class-plugin.php';

register_activation_hook(__FILE__, ['Todo_Plugin_Activator', 'activate']);

function run_todo_plugin()
{
    $plugin = new Todo_Plugin();
    $plugin->run();
}

run_todo_plugin();


