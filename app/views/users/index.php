<?php defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Users · GitHub Style</title>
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
      max-width: 960px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 0;
      border-bottom: 1px solid #d0d7de;
      margin-bottom: 1.5rem;
    }

    .header h1 {
      font-size: 1.5rem;
      font-weight: 600;
      color: #24292f;
    }

    .btn-logout {
      background-color: #f6f8fa;
      border: 1px solid rgba(27, 31, 36, 0.15);
      padding: 5px 16px;
      font-weight: 500;
      line-height: 20px;
      color: #24292f;
      border-radius: 6px;
      text-decoration: none;
      transition: background 0.2s;
    }

    .btn-logout:hover {
      background-color: #f3f4f6;
    }

    .welcome-banner {
      background: #ffffff;
      border: 1px solid #d0d7de;
      border-radius: 6px;
      padding: 1rem;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
    }

    .table-container {
      background: #ffffff;
      border: 1px solid #d0d7de;
      border-radius: 6px;
      overflow: hidden; /* To keep border-radius on table */
    }

    .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem;
      background-color: #f6f8fa;
      border-bottom: 1px solid #d0d7de;
    }

    .search-form {
      display: flex;
      gap: 0.5rem;
    }

    .search-input {
      padding: 8px 12px;
      border: 1px solid #d0d7de;
      border-radius: 6px;
      background-color: #ffffff;
      transition: all 0.2s;
      font-size: 0.9rem;
    }

    .search-input:focus {
      outline: none;
      border-color: #0969da;
      box-shadow: 0 0 0 2px rgba(9, 105, 218, 0.2);
    }

    .btn-search {
      background-color: #2da44e;
      border: 1px solid rgba(27, 31, 35, 0.15);
      color: white;
      padding: 8px 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.2s;
    }

    .btn-search:hover {
      background-color: #2c974b;
    }

    .btn-create {
        background-color: #2da44e;
        border: 1px solid rgba(27, 31, 35, 0.15);
        color: white;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        transition: background 0.2s;
    }
    
    .btn-create:hover {
        background-color: #2c974b;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid #d0d7de;
    }

    th {
      background-color: #f6f8fa;
      font-weight: 600;
      font-size: 0.8rem;
      text-transform: uppercase;
      color: #57606a;
    }

    td {
      font-size: 0.9rem;
    }

    .action-links a {
      color: #0969da;
      text-decoration: none;
      margin-right: 1rem;
      font-weight: 500;
    }

    .action-links a:hover {
      text-decoration: underline;
    }
    
    .action-links .disabled {
        color: #8c959f;
        pointer-events: none;
        cursor: default;
    }

    .footer {
      text-align: center;
      margin-top: 2rem;
      padding: 1rem 0;
      font-size: 0.75rem;
      color: #6e7781;
      border-top: 1px solid #d0d7de;
      width: 100%;
    }

    .pagination-container {
      margin-top: 1rem;
      padding: 1rem;
      display: flex;
      justify-content: center;
    }

    .pagination {
      display: flex;
      list-style: none;
      align-items: center;
    }
    
    .pagination a, .pagination span {
        margin: 0 0.25rem;
        padding: 0.5rem 1rem;
        text-decoration: none;
        border-radius: 6px;
        border: 1px solid #d0d7de;
        color: #0969da;
        background-color: #ffffff;
        transition: background-color 0.2s, color 0.2s, border-color 0.2s;
    }
    
    .pagination a:hover {
        background-color: #0969da;
        color: white;
    }
    
    .pagination .active {
        background-color: #0969da;
        color: white;
        border-color: #0969da;
        pointer-events: none;
    }
    
    .pagination .disabled {
        color: #8c959f;
        pointer-events: none;
        border-color: #d0d7de;
    }

  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Users</h1>
      <a href="<?= site_url('auth/logout') ?>" class="btn-logout">Logout</a>
    </div>

    <div class="welcome-banner">
      Welcome back, <strong><?= htmlspecialchars($logged_in_user['username']); ?></strong>!
    </div>

    <div class="table-container">
      <div class="table-header">
        <form action="<?= site_url('users') ?>" method="get" class="search-form">
          <input name="q" type="text" class="search-input" placeholder="Search users..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
          <button type="submit" class="btn-search">Search</button>
        </form>
        <a href="<?= site_url('users/create') ?>" class="btn-create">New User</a>
      </div>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($users)): ?>
            <tr>
              <td colspan="5" style="text-align:center; padding: 2rem;">No users found.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($users as $user): ?>
              <tr>
                <td><?= $user['id']; ?></td>
                <td><?= htmlspecialchars($user['username']); ?></td>
                <td><?= htmlspecialchars($user['email']); ?></td>
                <td><?= htmlspecialchars($user['role']); ?></td>
                <td class="action-links">
                  <a href="<?= site_url('users/update/' . $user['id']) ?>">Edit</a>
                  <?php if ($auth->is_admin() || $logged_in_user['id'] == $user['id']): ?>
                    <a href="<?= site_url('users/delete/' . $user['id']) ?>">Delete</a>
                  <?php else: ?>
                    <a href="#" class="disabled" title="You do not have permission to delete this user.">Delete</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

        <?php if (!empty($page)): ?>
            <div class="pagination-container">
                <div class="pagination">
                    <?= $page; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
  </div>
  
  <div class="footer">
    &copy; <?= date('Y') ?> YourAppName · All rights reserved.
  </div>
</body>
</html>
