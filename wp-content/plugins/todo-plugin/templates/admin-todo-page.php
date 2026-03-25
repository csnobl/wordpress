<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap tdp-wrap">
    <?php if ($success !== '') : ?>
        <div class="alert alert-success text-center tdp-notice">
            <?php echo esc_html($success); ?>
        </div>
    <?php endif; ?>

    <div class="container my-5">
        <div class="row">
            <div class="col text-center mb-5">
                <h1>Lets see what to do</h1>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="tdp-app-surface">
                    <table class="table table-striped table-theme align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Content</th>
                                <th>User</th>
                                <th>Status</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($todos)) : ?>
                                <?php foreach ($todos as $todo) : ?>
                                    <tr>
                                        <td><?php echo esc_html($todo->title); ?></td>
                                        <td><?php echo esc_html($todo->content ?? ''); ?></td>
                                        <td>
                                            <?php
                                            $user = $todo->user_id ? get_userdata($todo->user_id) : null;
                                            echo esc_html($user ? $user->user_login : 'Anonymous');
                                            ?>
                                        </td>

                                        <td>
                                            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                                <input type="hidden" name="action" value="todo_toggle">
                                                <input type="hidden" name="todo_id" value="<?php echo esc_attr($todo->id); ?>">
                                                <?php wp_nonce_field('todo_toggle_action', 'todo_toggle_nonce'); ?>

                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="is_completed"
                                                    <?php checked($todo->is_completed); ?>
                                                    onchange="this.form.submit()"
                                                >
                                            </form>
                                        </td>

                                        <td>
                                            <a
                                                href="<?php echo esc_url(admin_url('admin.php?page=todo-plugin&action=edit&id=' . $todo->id)); ?>"
                                                class="btn btn-outline-light btn-sm"
                                            >
                                                Edit
                                            </a>
                                        </td>

                                        <td>
                                            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                                <input type="hidden" name="action" value="todo_delete">
                                                <input type="hidden" name="todo_id" value="<?php echo esc_attr($todo->id); ?>">
                                                <?php wp_nonce_field('todo_delete_action', 'todo_delete_nonce'); ?>

                                                <button
                                                    type="submit"
                                                    class="btn tdp-btn-warn btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this todo?');"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6">No todos found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-1 d-flex justify-content-center">
                <div class="border-start border-secondary opacity-50 h-100"></div>
            </div>

            <div class="col-md-4">
                <?php if ($errors !== '') : ?>
                    <div class="alert alert-warning">
                        <ul class="mb-0">
                            <li><?php echo esc_html($errors); ?></li>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="tdp-app-surface">
                    <form
                        method="post"
                        action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                        class="d-grid gap-3"
                    >
                        <input type="hidden" name="action" value="todo_create">
                        <?php wp_nonce_field('todo_create_action', 'todo_create_nonce'); ?>

                        <input
                            name="title"
                            placeholder="Title"
                            class="form-control"
                            maxlength="200"
                            required
                        >

                        <textarea
                            name="content"
                            placeholder="Content"
                            class="form-control"
                            rows="5"
                        ></textarea>

                        <button
                            type="submit"
                            class="btn tdp-btn-accent w-100"
                        >
                            Add
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>