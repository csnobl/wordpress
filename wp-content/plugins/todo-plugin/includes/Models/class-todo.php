<?php

if (!defined('ABSPATH'))
    {
        exit;
    }

class Todo_Model
{
    public ?int $id;
    public string $title;
    public ?string $content;
    public bool $is_completed;
    public ?int $user_id;
    public ?string $deleted_at;
    public ?string $created_at;
    public ?string $updated_at;

    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->title = isset($data['title']) ? (string) $data['title'] : '';
        $this->content = isset($data['content']) ? (string) $data['content'] : null;
        $this->is_completed = !empty($data['is_completed']);
        $this->user_id = isset($data['user_id']) ? (int) $data['user_id'] : null;
        $this->deleted_at = $data['deleted_at'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }

    public static function from_db_row(object $row): self
    {
        return new self([
            'id' => $row->id ?? null,
            'title' => $row->title ?? '',
            'content' => $row->content ?? null,
            'is_completed' => $row->is_completed ?? 0,
            'user_id' => $row->user_id ?? null,
            'deleted_at' => $row->deleted_at ?? null,
            'created_at' => $row->created_at ?? null,
            'updated_at' => $row->updated_at ?? null,
        ]);
    }
}