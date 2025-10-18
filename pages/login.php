<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      display: flex;
      width: 900px;
      height: 520px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      background: #fff;
      position: relative;
    }

    .form-section {
      width: 50%;
      overflow: hidden;
      background: #fff;
    }

    .form-wrapper {
      display: flex;
      width: 200%;
      height: 100%;
      transition: transform 0.6s ease-in-out;
    }

    .container.signup-active .form-wrapper {
      transform: translateX(-50%);
    }

    .form-panel {
      width: 50%;
      padding: 60px 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: #fff;
    }

    .form-panel h2 {
      margin-bottom: 30px;
      font-size: 26px;
      color: #222;
      font-weight: 700;
    }

    .input-container {
      display: flex;
      align-items: center;
      background: #f4f6fb;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 10px 14px;
      margin-bottom: 15px;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .input-container:focus-within {
      border-color: #4b6cb7;
      box-shadow: 0 0 5px rgba(75, 108, 183, 0.4);
      background: #fff;
    }

    .input-container i {
      color: #4b6cb7;
      margin-right: 10px;
    }

    .input-container input {
      border: none;
      background: transparent;
      outline: none;
      font-size: 15px;
      width: 100%;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #4b6cb7;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 5px;
      transition: background 0.3s;
    }

    button:hover { background: #395591; }

    .forgot,
    .toggle {
      text-align: center;
      margin-top: 15px;
    }

    .forgot a,
    .toggle a {
      color: #4b6cb7;
      text-decoration: none;
      font-size: 14px;
      cursor: pointer;
    }

    .forgot a:hover,
    .toggle a:hover {
      text-decoration: underline;
    }

    .logo-panel {
      width: 50%;
      background: linear-gradient(135deg, #4b6cb7, #182848);
      color: #fff;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 40px;
    }

    .logo {
      width: 120px;
      height: 120px;
      background: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 25px;
    }

    .logo span {
      color: #4b6cb7;
      font-weight: bold;
      font-size: 22px;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        width: 95%;
        height: auto;
      }
      .form-section,
      .logo-panel {
        width: 100%;
        height: auto;
      }
      .form-wrapper {
        flex-direction: column;
        width: 100%;
        transform: none !important;
      }
    }
  </style>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>
  <div class="container" id="authContainer">
    <div class="form-section">
      <div class="form-wrapper">
        <!-- LOGIN -->
        <div class="form-panel login-panel">
          <h2>Login</h2>
          <form action="login_action.php" method="POST">
            <div class="input-container">
              <i class="fas fa-user"></i>
              <input type="email" name="email" placeholder="Email" required />
            </div>
            <div class="input-container">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" placeholder="Password" required />
            </div>
            <button type="submit">Login</button>
            <a href="homepage.php" class="text-secondary-600 hover:text-primary transition-smooth"></a>
          </form>
          <div class="toggle">
            <a onclick="showSignup()">Don't have an account? Sign up</a>
          </div>
        </div>

        <!-- SIGNUP -->
        <div class="form-panel signup-panel">
          <h2>Create Account</h2>
          <form action="signup_action.php" method="POST">
            <div class="input-container">
              <i class="fas fa-user"></i>
              <input type="text" name="name" placeholder="Full Name" required />
            </div>
            <div class="input-container">
              <i class="fas fa-envelope"></i>
              <input type="email" name="email" placeholder="Email" required />
            </div>
            <div class="input-container">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" placeholder="Password" required />
            </div>
            <button type="submit">Sign Up</button>
          </form>
          <div class="toggle">
            <a onclick="showLogin()">Already have an account? Login</a>
          </div>
        </div>
      </div>
    </div>

    <div class="logo-panel">
  <div class="logo">
  <img src="../photo/photo2.png" alt="Logo" style="width: 120px; height: 120px; border-radius: 50%;">
</div>
  <h2>Welcome to BlogCraft</h2>
  <p>Empowering the Next Generation of Digital Storytellers.</p>
</div>

  <script>
    const container = document.getElementById("authContainer");
    function showSignup() { container.classList.add("signup-active"); }
    function showLogin() { container.classList.remove("signup-active"); }
  </script>
</body>
</html>
