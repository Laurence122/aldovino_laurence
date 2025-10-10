<?php defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account · GitHub Style</title>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  />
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
      justify-content: center;
      min-height: 100vh;
    }

    .register-container {
      background: #ffffff;
      border: 1px solid #d0d7de;
      border-radius: 6px;
      width: 380px;
      padding: 24px;
      box-shadow: 0 1px 3px rgba(27, 31, 35, 0.12);
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .register-container h1 {
      text-align: center;
      font-size: 1.5rem;
      font-weight: 500;
      color: #24292f;
      margin-bottom: 1.5rem;
    }

    .inputBox {
      margin-bottom: 1rem;
    }

    .inputBox label {
      display: block;
      font-size: 0.875rem;
      color: #24292f;
      margin-bottom: 6px;
      font-weight: 600;
    }

    .inputBox input,
    .inputBox select {
      width: 100%;
      padding: 10px 12px;
      font-size: 0.9rem;
      border: 1px solid #d0d7de;
      border-radius: 6px;
      background-color: #f6f8fa;
      transition: all 0.2s;
    }

    .inputBox input:focus,
    .inputBox select:focus {
      outline: none;
      border-color: #0969da;
      background-color: #ffffff;
      box-shadow: 0 0 0 2px rgba(9, 105, 218, 0.2);
    }

    .password-wrapper {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #57606a;
      opacity: 0.8;
      font-size: 1rem;
    }

    .toggle-password:hover {
      opacity: 1;
    }

    button {
      width: 100%;
      background-color: #2da44e;
      border: 1px solid rgba(27, 31, 35, 0.15);
      color: white;
      font-weight: 600;
      padding: 10px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.2s;
      margin-top: 10px;
    }

    button:hover {
      background-color: #2c974b;
    }

    .group {
      text-align: center;
      margin-top: 20px;
    }

    .group a {
      color: #0969da;
      text-decoration: none;
      font-size: 0.9rem;
    }

    .group a:hover {
      text-decoration: underline;
    }

    .footer {
      text-align: center;
      font-size: 0.75rem;
      color: #6e7781;
      margin-top: 25px;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h1>Create your account</h1>

    <form method="POST" action="<?= site_url('auth/register'); ?>">
      <div class="inputBox">
        <label for="username">Username</label>
        <input type="text" name="username" placeholder="Enter your username" required />
      </div>

      <div class="inputBox">
        <label for="email">Email</label>
        <input type="email" name="email" placeholder="Enter your email" required />
      </div>

      <div class="inputBox">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input type="password" id="password" name="password" placeholder="Enter password" required />
          <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
        </div>
      </div>

      <div class="inputBox">
        <label for="confirmPassword">Confirm Password</label>
        <div class="password-wrapper">
          <input type="password" id="confirmPassword" name="confirm_password" placeholder="Re-enter password" required />
          <i class="fa-solid fa-eye toggle-password" id="toggleConfirmPassword"></i>
        </div>
      </div>

      <div class="inputBox">
        <label for="role">Role</label>
        <select name="role" required>
          <option value="user" selected>User</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <button type="submit">Sign up</button>
    </form>

    <div class="group">
      <p>Already have an account? <a href="<?= site_url('auth/login'); ?>">Sign in</a></p>
    </div>
  </div>

  <div class="footer">
    © <?= date('Y'); ?> YourAppName · All rights reserved.
  </div>

  <script>
    function toggleVisibility(toggleId, inputId) {
      const toggle = document.getElementById(toggleId);
      const input = document.getElementById(inputId);

      toggle.addEventListener("click", function () {
        const type = input.getAttribute("type") === "password" ? "text" : "password";
        input.setAttribute("type", type);
        this.classList.toggle("fa-eye");
        this.classList.toggle("fa-eye-slash");
      });
    }

    toggleVisibility("togglePassword", "password");
    toggleVisibility("toggleConfirmPassword", "confirmPassword");
  </script>
</body>
</html>
