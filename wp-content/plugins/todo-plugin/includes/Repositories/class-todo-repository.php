<?php

if (!defined('ABSPATH'))
{
    exit;
}

class todo_repository
{
    private wpdb $wpdb;
    private string $table;

    public function __construct(wpdb $wpdb)
    {
        $this->wpdb = $wpdb;
        $this->table = $this->wpdb->prefix . 'todos'; 
    }

    public function get_all(): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE deleted_at is NULL
                ORDER BY created_at DESC";

        $rows = $this->wpdb->get_results($sql);

        return array_map(fn($row) => Todo_Model::from_db_row($row), $rows);
    }

    public function get_all_by_user_id(int $user_id): array
    {
        $sql = $this->wpdb->prepare(
            "SELECT * FROM {this->table}
            WHERE deleted_at IS NULL
            ORDER BY created_at DESC",
            $user_id
        );

        $rows = $this->wpdb->get_results($sql);

        return array_map(fn($row) => Todo_Model::from_db_row($row), $rows);
    }

    public function find(int $id): ?Todo_Model
    {
        $sql = $this->wpdb->prepare(
            "SELECT * FROM {$this->table}
            WHERE id = %d 
            AND deleted_at is NULL
            LIMIT 1",
            $id
        );

        $row = $this->wpdb->get_row($sql);

        return $row ? Todo_Model::from_db_row($row) : null;
    }

    public function create(array $data): int|false
    {
        $now = current_time ('mysql');

        $inserted = $this->wpdb->insert(
            $this->table,
            [
                'title' => $data['title'],
                'content' => $data['content'] ?? null,
                'is_completed' => !empty($data['is_completed']) ? 1 : 0,
                'user_id' => $data['user_id'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            ['%s', '%s', '%d', '%d', '%s', '%s']
        );

        if ($inserted === false)
        {
            return false;
        }

        return (int) $this->wpdb->insert_id;
    }

    public function update(int $id, array $data): bool
    {
        $updated = $this->wpdb->update(
            $this->table,
            [
                'title' => $data['title'],
                'content' => $data['content'] ?? null,
                'is_completed' => !empty($data['is_completed']) ? 1 : 0,
                'user_id' => $data['user_id'] ?? null,
                'updated_at' => current_time('mysql'),
            ],
            ['id' => $id],
            ['%s', '%s', '%d', '%d', '%s'],
            ['%d']
        );

        return $updated !== false;
    }

    public function toggle_completed(int $id): bool
    {
        $todo = $this->find($id);

        if (!$todo)
        {
            return false;
        }

        $new_value = $todo->is_completed ? 0 : 1;

        $updated = $this->wpdb->update(
            $this->table,
            [
                'is_completed' => $new_value,
                'updated_at' => current_time('mysql'),
            ],
            ['id' => $id],
            ['%d', '%s'],
            ['%d']
        );

        return $updated !== false;
    }

    public function soft_delete(int $id): bool
    {
        $updated = $this->wpdb->update(
            $this->table,
            [
                'updated_at' => current_time('mysql'),
                'deleted_at' => current_time('mysql'),
            ],
            ['id' => $id],
            ['%s', '%s'],
            ['%d']
        );

        return $updated !== false;
    }

    public function get_users_for_owner_dropdown(): array
    {
        $users = get_users([
            'ORDER BY' => 'login',
            'ORDER' => 'asc',
            'FIELDS' => ['id', 'user_login'],
        ]);

        return is_array($users) ? $users : [];
    }
}