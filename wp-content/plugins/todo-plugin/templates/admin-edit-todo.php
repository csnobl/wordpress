<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap tdp-wrap">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="text-center tdp-title-space">
                    <h1 class="mb-1">Edit your To Do</h1>
                </div>

                <?php if ($errors !== '') : ?>
                    <div class="alert alert-warning">
                        <ul class="mb-0">
                            <li><?php echo esc_html($errors); ?></li>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($success !== '') : ?>
                    <div class="alert alert-success">
                        <?php echo esc_html($success); ?>
                    </div>
                <?php endif; ?>

                <div class="tdp-app-surface">
                    <form
                        method="post"
                        action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                        class="d-grid gap-3"
                    >
                        <input type="hidden" name="action" value="todo_update">
                        <input type="hidden" name="todo_id" value="<?php echo esc_attr($todo->id); ?>">
                        <?php wp_nonce_field('todo_update_action', 'todo_update_nonce'); ?>

                        <div>
                            <input
                                name="title"
                                value="<?php echo esc_attr($todo->title); ?>"
                                class="form-control"
                                maxlength="200"
                                required
                            >
                        </div>

                        <div>
                            <textarea
                                name="content"
                                rows="5"
                                class="form-control"
                            ><?php echo esc_textarea($todo->content ?? ''); ?></textarea>
                        </div>

                        <?php if ($is_admin) : ?>
                            <div class="mb-3">
                                <label class="form-label">Owner</label>
                                <select name="user_id" class="form-select">
                                    <?php foreach ($users as $user) : ?>
                                        <option
                                            value="<?php echo esc_attr($user->ID); ?>"
                                            <?php selected((int) $todo->user_id, (int) $user->ID); ?>
                                        >
                                            <?php echo esc_html($user->user_login); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="is_completed"
                                name="is_completed"
                                value="1"
                                <?php checked($todo->is_completed); ?>
                            >
                            <label class="form-check-label" for="is_completed">
                                Status
                            </label>
                        </div>

                        <div class="d-flex gap-2 pt-2">
                            <button type="submit" class="btn tdp-btn-accent flex-grow-1">Save</button>
                            <a href="<?php echo esc_url(admin_url('admin.php?page=todo-plugin')); ?>" class="btn tdp-btn-warn flex-grow-1">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>