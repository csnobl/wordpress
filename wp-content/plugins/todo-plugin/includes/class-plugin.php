<?php

if (!defined('ABSPATH'))
{
    exit;
}

class Todo_Plugin
{
    public function run()
    {
        add_action('plugins_loaded', [$this, 'init']);
    }

    public function init()
    {
        require_once TODO_PLUGIN_PATH . 'includes/Models/class-todo.php';
        require_once TODO_PLUGIN_PATH . 'includes/Services/class-auth-service.php';
        require_once TODO_PLUGIN_PATH . 'includes/Repositories/class-todo-repository.php';
        require_once TODO_PLUGIN_PATH . 'admin/class-admin-page.php';

        global $wpdb;

        $repository = new todo_repository($wpdb);
        $auth_service = new todo_auth_service();

        $admin_page = new Admin_Page($repository, $auth_service);
        $admin_page->Register();
    }
}