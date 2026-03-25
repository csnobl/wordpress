<?php

if (!defined('ABSPATH'))
    {
        exit;
    }

class Todo_Auth_Service
{
    public function is_logged_in(): bool
    {
        return is_user_logged_in();
    }

    public function get_current_user_id(): int
    {
        return get_current_user_id();
    }

    public function is_admin(): bool
    {
        return current_user_can('manage_options');
    }

    public function can_access_todo(Todo_Model $todo): bool
    {
        if ($this->is_admin())
            return true;

        return $this->is_logged_in() && $todo->user_id === $this->get_current_user_id();
    }
}