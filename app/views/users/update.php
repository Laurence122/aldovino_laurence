<?php defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update User · GitHub Style</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="/css/update.css">
</head>
<body>
  <div class="auth-form">
    <div class="auth-form-header">
      <h1>Update User</h1>
    </div>
    <form action="<?= site_url('users/update/' . $user['id']) ?>" method="POST" class="auth-form-body">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" class="form-control" value="<?= html_escape($user['username']); ?>" required>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= html_escape($user['email']); ?>" required>
      </div>
      
      <?php if (isset($is_admin) && $is_admin): ?>
        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" class="form-control" required>
                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>
        <div class="form-group">
            <label for="password">Password (leave blank to keep current)</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>
      <?php endif; ?>
      
      <button type="submit" class="btn btn-primary">Update User</button>
    </form>
     <p class="login-callout">
      <a href="<?= site_url('/users') ?>">Return to Home</a>
    </p>
  </div>
</body>
</html>
