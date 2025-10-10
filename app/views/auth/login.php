<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign in to Your Account · GitHub Style</title>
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

    .login-container {
      background: #ffffff;
      border: 1px solid #d0d7de;
      border-radius: 6px;
      width: 340px;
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

    .login-container h1 {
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

    .inputBox input {
      width: 100%;
      padding: 10px 12px;
      font-size: 0.9rem;
      border: 1px solid #d0d7de;
      border-radius: 6px;
      background-color: #f6f8fa;
      transition: background 0.2s, border 0.2s;
    }

    .inputBox input:focus {
      outline: none;
      border-color: #0969da;
      background-color: #ffffff;
      box-shadow: 0 0 0 2px rgba(9, 105, 218, 0.2);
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

    .password-wrapper {
      position: relative;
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
    }

    button:hover {
      background-color: #2c974b;
    }

    .error-box {
      background: #ffebe9;
      color: #cf222e;
      border: 1px solid #ffd0d0;
      border-radius: 6px;
      padding: 8px;
      margin-bottom: 1rem;
      text-align: center;
      font-size: 0.85rem;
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
  <div class="login-container">
    <h1>Sign in to your account</h1>

    <?php if (!empty($error)): ?>
      <div class="error-box">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('auth/login') ?>">
      <div class="inputBox">
        <label for="username">Username</label>
        <input type="text" name="username" placeholder="Enter your username" required />
      </div>

      <div class="inputBox">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input type="password" name="password" id="password" placeholder="Enter your password" required />
          <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
        </div>
      </div>

      <button type="submit">Sign in</button>
    </form>

    <div class="group">
      <p>
        New to the site?
        <a href="<?= site_url('auth/register'); ?>">Create an account</a>
      </p>
    </div>
  </div>

  <div class="footer">
    © <?= date('Y'); ?> YourAppName · All rights reserved.
  </div>

  <script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      this.classList.toggle('fa-eye');
      this.classList.toggle('fa-eye-slash');
    });
  </script>
</body>
</html>
