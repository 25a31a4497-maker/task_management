<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login / Signup | Task Management</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Roboto,sans-serif; }
    body { background:#f0f7f0; display:flex; align-items:center; min-height:100vh; padding:1.5rem; flex-direction:column; }
    .wrapper { max-width:1000px; width:100%; background:white; border-radius:32px; box-shadow:0 12px 28px rgba(0,40,0,0.15); border:2px solid #2e7d32; }
    .nav-bar { background:#1b5e20; padding:1rem 2rem; display:flex; gap:2rem; flex-wrap:wrap; border-bottom:3px solid #2e7d32; }
    .nav-bar a { color:white; text-decoration:none; font-weight:600; font-size:1.1rem; border-radius:30px; padding:0.25rem 0.5rem; }
    .nav-bar a:hover { background:#2e7d32; }
    .main-content { padding:2.5rem 2rem; background:white; }
    h1 { color:#1b5e20; margin-bottom:1rem; border-left:12px solid #2e7d32; padding-left:1.5rem; }
    .form-card { background:#e8f5e9; border-radius:28px; padding:2rem; margin:2rem 0; border:2px solid #1b5e20; }
    .form-group { margin-bottom:1.5rem; }
    label { display:block; color:#1b5e20; font-weight:600; margin-bottom:0.3rem; }
    input { width:100%; padding:0.9rem 1.2rem; border:2px solid #2e7d32; border-radius:40px; background:white; }
    .btn { background:#2e7d32; color:white; border:none; padding:0.9rem 1.8rem; font-size:1.2rem; font-weight:600; border-radius:60px; cursor:pointer; box-shadow:0 6px 0 #1b5e20; width:100%; transition:0.1s; text-decoration:none; display:inline-block; text-align:center; border:2px solid #1b5e20; }
    .btn:hover { background:#1b5e20; transform:translateY(2px); box-shadow:0 4px 0 #0a3b0e; }
    hr { border:2px solid #2e7d32; margin:2rem 0; border-radius:10px; }
    .back-home { display:block; text-align:center; margin-top:1.8rem; color:#1b5e20; font-weight:700; font-size:1.1rem; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="nav-bar">
      <a href="homepage.html">🏠 HOME</a>
      <a href="login.html">🔐 LOGIN</a>
      <a href="dashboard.html">📊 DASHBOARD</a>
      <a href="about.html">📄 ABOUT</a>
      <a href="help.html">❓ HELP</a>
      <a href="privacy.html">🛡️ PRIVACY</a>
    </div>

    <div class="main-content">
      <h1>🔐 Login or Sign up</h1>

      <!-- LOGIN FORM -->
      <div class="form-card">
        <h2 style="color:#1b5e20;">➡️ Login</h2>
        <div class="form-group"><label>Email</label><input type="email" placeholder="student@example.com"></div>
        <div class="form-group"><label>Password</label><input type="password" placeholder="••••••••"></div>
        <a href="dashboard.html" class="btn">GO TO DASHBOARD →</a>
        <p style="margin-top:1.2rem; text-align:center;">(demo — click to enter dashboard)</p>
      </div>

      <!-- SIGNUP FORM -->
      <div class="form-card">
        <h2 style="color:#1b5e20;">📝 Signup</h2>
        <div class="form-group"><label>Full name</label><input type="text" placeholder="Alex Johnson"></div>
        <div class="form-group"><label>Email</label><input type="email" placeholder="alex@college.edu"></div>
        <div class="form-group"><label>Password</label><input type="password" placeholder="create strong"></div>
        <button class="btn">CREATE ACCOUNT</button>
      </div>

      <hr>
      <a href="homepage.html" class="back-home">← Back to homepage</a>
    </div>
  </div>
</body>
</html>