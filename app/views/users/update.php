<?php defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update User · GitHub Style</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
    }

    body {
      background-color: #f6f8fa;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
      padding-top: 2rem;
    }

    .container {
      width: 90%;
      max-width: 500px;
    }

    .form-container {
      background: #ffffff;
      border: 1px solid #d0d7de;
      border-radius: 6px;
      padding: 1.5rem;
    }

    .form-header h1 {
      font-size: 1.5rem;
      font-weight: 600;
      color: #24292f;
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .form-group {
      margin-bottom: 1rem;
    }

    .form-group label {
      display: block;
      font-weight: 500;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
    }

    .form-control {
      width: 100%;
      padding: 8px 12px;
      border: 1px solid #d0d7de;
      border-radius: 6px;
      background-color: #f6f8fa;
      transition: all 0.2s;
      font-size: 0.9rem;
    }

    .form-control:focus {
      outline: none;
      border-color: #0969da;
      box-shadow: 0 0 0 3px rgba(9, 105, 218, 0.3);
      background-color: #ffffff;
    }

    .btn {
      display: block;
      width: 100%;
      text-align: center;
      background-color: #2da44e;
      border: 1px solid rgba(27, 31, 35, 0.15);
      color: white;
      padding: 10px 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.2s;
      font-weight: 500;
      font-size: 0.9rem;
    }

    .btn:hover {
      background-color: #2c974b;
    }
    
    .home-link {
        display: block;
        text-align: center;
        margin-top: 1.5rem;
        color: #0969da;
        text-decoration: none;
        font-size: 0.9rem;
    }
    
    .home-link:hover {
        text-decoration: underline;
    }

  </style>
</head>
<body>
  <div class="container">
    <div class="form-container">
      <div class="form-header">
        <h1>Update User</h1>
      </div>
      <form action="<?= site_url('users/update/' . $user['id']) ?>" method="POST">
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
        
        <button type="submit" class="btn">Update User</button>
      </form>
    </div>
    <a href="<?= site_url('/users') ?>" class="home-link">Return to Home</a>
  </div>
</body>
</html>
