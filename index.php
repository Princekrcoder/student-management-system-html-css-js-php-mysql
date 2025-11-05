<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Management Login</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/login.css" />
  </head>
  <body>
    <div class="container">
      <!-- Navbar -->
      <div class="nav">
        <div class="logo">Student Management System</div>
        <div class="nav-links">
          <a href="#">Home</a>
          <a href="#">About</a>
          <a href="#">Features</a>
        </div>
      </div>

      <!-- Login Panel -->
      <div class="panel">
        <div class="avatar">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
            <path
              d="M12 12c2.3 0 4.2-1.9 4.2-4.2S14.3 3.6 12 3.6 7.8 5.5 7.8 7.8 9.7 12 12 12z"
              stroke="rgba(255,255,255,0.9)"
              stroke-width="1.4"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
            <path
              d="M3 21c0-4 3.6-7.2 9-7.2s9 3.2 9 7.2"
              stroke="rgba(255,255,255,0.6)"
              stroke-width="1.4"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>
        </div>

        <h2 class="title">Login</h2>
        <p class="subtitle">Sign in to access your dashboard</p>

        <!-- ✅ Updated form -->
        <form id="loginForm" method="POST" action="login.php">
          <label for="username">Username</label>
          <div class="input">
            <input
              id="username"
              name="username"
              placeholder="Enter your ID or name"
              autocomplete="username"
              required
            />
          </div>

          <label for="password">Password</label>
          <div class="input">
            <input
              id="password"
              name="password"
              type="password"
              placeholder="••••••••"
              autocomplete="current-password"
              required
            />
            <button id="toggle" type="button" title="Show/Hide">👁️</button>
          </div>

          <button class="btn" type="submit">LOGIN</button>

          <div class="meta">
            <label><input type="checkbox" /> Remember me</label>
            <div class="forgot">Forgot password?</div>
          </div>
        </form>
      </div>

      <!-- Hero Section -->
      <div class="hero">
        <h1>Welcome to <br />Student Management System</h1>
        <p>
          Manage student records, attendance, and performance easily. Sign in to
          get started or explore the demo mode.
        </p>
      </div>

      <!-- Footer -->
      <footer class="footer">
        <p>💻 Designed & Developed by <strong>Prince Kumar</strong></p>
        <div class="social">
          <a href="https://github.com/Princekrcoder" target="_blank">
            <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/github.svg" alt="GitHub" />
          </a>
          <a href="https://www.linkedin.com/in/princekrcoder" target="_blank">
            <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/linkedin.svg" alt="LinkedIn" />
          </a>
        </div>
        <p>© 2025 Student Management System | All Rights Reserved</p>
      </footer>
    </div>

    <!-- ✅ Password toggle -->
    <script>
      const toggle = document.getElementById("toggle");
      const pwd = document.getElementById("password");

      toggle.addEventListener("click", () => {
        const show = pwd.type === "password";
        pwd.type = show ? "text" : "password";
        toggle.textContent = show ? "🙈" : "👁️";
      });
    </script>
  </body>
</html>
