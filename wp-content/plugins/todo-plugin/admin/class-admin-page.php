<?php

if (!defined('ABSPATH'))
{
    exit;
}

class Admin_Page
{
    private Todo_Repository $repository;
    private Todo_Auth_Service $auth_service;

    public function __construct(Todo_Repository $repository, Todo_Auth_Service $auth_service)
    {
        $this->repository = $repository;
        $this->auth_service = $auth_service;
    }

    public function register()
    {
        add_action('admin_menu', [$this, 'add_menu_page']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('admin_post_todo_create', [$this, 'handle_create']);
        add_action('admin_post_todo_toggle', [$this, 'handle_toggle']);
        add_action('admin_post_todo_delete', [$this, 'handle_delete']);
        add_action('admin_post_todo_update', [$this, 'handle_update']);
    }

    public function add_menu_page()
    {
        add_menu_page(
            'Todos',
            'Todos',
            'read',
            'todo-plugin',
            [$this, 'render_page'],
            'dashicons-list-view',
            25
        );
    }

    public function enqueue_assets(string $hook)
    {
        if ($hook !== 'toplevel_page_todo-plugin')
        {
            return;
        }

        wp_enqueue_style(
            'todo-plugin-bootstrap',
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
            [],
            '5.3.3'
        );

        wp_enqueue_style(
            'todo-plugin-admin',
            TODO_PLUGIN_URL . 'assets/css/admin.css',
            ['todo-plugin-bootstrap'],
            time()
        );
    }

    public function render_page()
    {
        if (!$this->auth_service->is_logged_in())
        {
            wp_die('You must be logged in to access this page');
        }

        $action = isset($_GET['action']) ? sanitize_text_field(wp_unslash($_GET['action'])) : '';

        if ($action === 'edit')
        {
            $this->render_edit_page();
            return;
        }

        $todos = $this->auth_service->is_admin()
        ? $this->repository->get_all()
        : $this->repository->get_all_by_user_id($this->auth_service->get_current_user_id());

        $errors = isset($_GET['todo_error']) ? sanitize_text_field(wp_unslash($_GET['todo_error'])) : '';
        $success = isset($_GET['todo_success']) ? sanitize_text_field(wp_unslash($_GET['todo_success'])) : '';

        include TODO_PLUGIN_PATH . 'templates/admin-todo-page.php';
    }

    public function handle_create()
    {
        if(!$this->auth_service->is_logged_in())
        {
            wp_die('You must be logged in to access this page');
        }

        if (!isset($_POST['todo_create_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['todo_create_nonce'])), 'todo_create_action'))
        {
            wp_die('Invalid request.');
        }

        $title = isset($_POST['title']) ? sanitize_text_field(wp_unslash($_POST['title'])) : '';
        $content = isset($_POST['content']) ? sanitize_text_field(wp_unslash($_POST['content'])) : '';

        if ($title === '')
        {
            $this->redirect_with_message('Title is required.', '', true);
        }

        if (mb_strlen($title)> 200)
        {
            $this->redirect_with_message('Title may be no longer than 200 characters.', '', true);
        }

        $created = $this->repository->create([
            'title' => $title,
            'content' => $content,
            'user_id' => $this->auth_service->get_current_user_id(),
            'is_completed' => 0,
        ]);

        if ($created === false)
        {
            $this->redirect_with_message('Could not create todo.', '', true);
        }

        $this->redirect_with_message('', 'Todo created successfully.');
    }

    public function handle_toggle()
    {
        if (!$this->auth_service->is_logged_in())
        {
            wp_die('You must be logged in to access this page.');
        }

        if (
            !isset($_POST['todo_toggle_nonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['todo_toggle_nonce'])),
            'todo_toggle_action')
            )
        {
            wp_die('Invalid request.');
        }

        $todo_id = isset($_POST['todo_id']) ? (int) $_POST['todo_id'] : 0;

        if ($todo_id <= 0)
        {
            $this->redirect_with_message('Invalid todo id.', '', true);
        }

        $todo = $this->repository->find($todo_id);

        if (!$this->auth_service->can_access_todo($todo))
        {
            wp_die('You are not allowed to modify this todo.');
        }

        $updated = $this->repository->toggle_completed($todo_id);

        if (!$updated)
        {
            $this->redirect_with_message('Could not update todo status.', '', true);
        }

        $this->redirect_with_message('', 'Todo status updated.');
    }

    public function handle_delete()
    {
        if (!$this->auth_service->is_logged_in())
        {
            wp_die('You must be logged in to access this page.');
        }

        if (
            !isset($_POST['todo_delete_nonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['todo_delete_nonce'])),
            'todo_delete_action')
            )
        {
            wp_die('Invalid request.');
        } 

        $todo_id = isset($_POST['todo_id']) ? (int) wp_unslash($_POST['todo_id']) : 0;

        if ($todo_id <= 0)
        {
            $this->redirect_with_message('Invalid todo id.', '', true);
        }

        $todo = $this->repository->find($todo_id);

        if (!$todo)
        {
            $this->redirect_with_message('Todo not found.', '', true);
        }
        
        if (!$this->auth_service->can_access_todo($todo))
        {
            wp_die('You are not allowed to delete this todo.');
        }

        $deleted = $this->repository->soft_delete($todo_id);

        if (!$deleted)
        {
            $this->redirect_with_message('Could not delete todo.', '', true);
        }

        $this->redirect_with_message('', 'Todo deleted.');
    }

    private function render_edit_page()
    {
        $todo_id = isset($_GET['id']) ? (int) wp_unslash($_GET['id']) : 0;

        if ($todo_id <= 0)
        {
            wp_die('Invalid todo id.');
        }

        $todo = $this->repository->find($todo_id);

        if (!$todo)
        {
            wp_die('Cannot find todo.', '', true);
        }

        $access = $this->auth_service->can_access_todo($todo);

        if (!$access)
        {
            wp_die('You are not allowed to edit this todo.');
        }

        $is_admin = $this->auth_service->is_admin();
        $users = $is_admin ? $this->repository->get_users_for_owner_dropdown() : [];

        $errors = isset($_GET['todo_error']) ? sanitize_text_field(wp_unslash($_GET['todo_error'])) : '';
        $success = isset($_GET['todo_success']) ? sanitize_text_field(wp_unslash($_GET['todo_success'])) : '';

        include TODO_PLUGIN_PATH . 'templates/admin-edit-todo.php';
    }

    public function handle_update()
    {
        if (!$this->auth_service->is_logged_in())
        {
            wp_die('You must be logged in.');
        }

        if (!isset($_POST['todo_update_nonce']) ||
            !wp_verify_nonce(
                sanitize_text_field(wp_unslash($_POST['todo_update_nonce'])), 
                'todo_update_action'
        ))
        {
            wp_die('Invalid request.');
        }

        $todo_id = isset($_POST['todo_id']) ? (int) wp_unslash($_POST['todo_id']) : 0;
        
        if ($todo_id <= 0)
        {
            $this->redirect_to_edit_with_message(0, 'Invalid todo id.', true);
        }

        $todo = $this->repository->find($todo_id);

        if (!$todo)
        {
            $this->redirect_to_edit_with_message($todo_id, 'Cannot find todo.', true);
        }

        $access = $this->auth_service->can_access_todo($todo);

        if (!$access)
        {
            wp_die('You are not allowed to update this todo');
        }

        $title = isset($_POST['title']) ? sanitize_text_field(wp_unslash($_POST['title'])) : '';
        if ($title === '')
        {
            $this->redirect_to_edit_with_message(todo_id, 'Title is required.', );
        }

        if (mb_strlen($title) > 200)
        {
            $this->redirect_to_edit_with_message($todo_id, 'Title may not be longer than 200 characters.', true);
        }

        $content = isset($_POST['content']) ? sanitize_text_field(wp_unslash($_POST['content'])) : '';
        $is_completed = isset($_POST['is_completed']) ? 1 : 0;

        $user_id_to_save = $todo->user_id;
        
        if ($this->auth_service->is_admin())
        {
            $posted_user_id = isset($_POST['user_id']) ? (int) wp_unslash($_POST['user_id']) : 0;

            if ($posted_user_id > 0)
            {
                $user_id_to_save = $posted_user_id;
            }
        }

        $updated = $this->repository->update(
            $todo_id,
            [
            'title' => $title, 
            'content' => $content,
            'is_completed' =>  $is_completed,
            'user_id' => $user_id_to_save,
            ]
        );

        if (!$updated)
        {
            $this->redirect_to_edit_with_message($todo_id, 'Could not update todo.', true);
        }

        $this->redirect_to_edit_with_message($todo_id, 'Todo updated with success');
    }
    
    private function redirect_with_message(string $error = '', string $success = '', bool $is_error = false)
    {
        $url = admin_url('admin.php?page=todo-plugin');

        if ($is_error && $error !== '')
        {
            $url = add_query_arg('todo_error', rawurlencode($error), $url);
        }

        if (!$is_error && $success !== '')
        {
            $url = add_query_arg('todo_success', rawurlencode($success), $url);
        }

        wp_safe_redirect($url);
        exit;
    }

    private function redirect_to_edit_with_message(int $todo_id, string $message = '', bool $is_error = false )
    {
        $url = admin_url('admin.php?page=todo-plugin&action=edit&id=' . $todo_id);

        if ($is_error && $message  !== '')
        {
            $url = add_query_arg('todo_error', rawurlencode($message), $url);
        }

        if (!$is_error && $message  !== '')
        {
            $url = add_query_arg('todo_success', rawurlencode($message), $url);
        }

        wp_safe_redirect($url);
        exit;
    }
}