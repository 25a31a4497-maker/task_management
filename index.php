<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow · manage with ease</title>
    <!-- Font Awesome for clean icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: linear-gradient(145deg, #f9fbfd 0%, #f2f6fa 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #1e2b3c;
        }

        /* navigation bar */
        .navbar {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 4px 20px rgba(0, 20, 30, 0.08);
            padding: 0.9rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(110, 130, 150, 0.15);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .logo-icon {
            font-size: 1.7rem;
            color: #2b4f6e;
        }

        .logo-text {
            font-weight: 600;
            font-size: 1.35rem;
            letter-spacing: -0.3px;
            background: linear-gradient(130deg, #1d3b5c, #2b5879);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2.2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            font-weight: 500;
            color: #1e3b4f;
            transition: 0.2s ease;
            font-size: 1rem;
            padding: 0.3rem 0;
            border-bottom: 2px solid transparent;
        }

        .nav-links a:hover {
            color: #0d2c41;
            border-bottom-color: #4f8bb1;
        }

        /* main content */
        .main-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem 4rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        /* card style for homepage content */
        .hero-card {
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.7);
            box-shadow: 0 20px 40px -15px rgba(28, 52, 74, 0.2);
            border-radius: 48px;
            padding: 3.5rem 3rem;
            width: 100%;
            max-width: 900px;
            text-align: center;
        }

        /* website title */
        .site-title {
            font-size: 3.8rem;
            font-weight: 700;
            letter-spacing: -1.5px;
            line-height: 1.1;
            background: linear-gradient(145deg, #1b3447, #2b5e82);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            text-shadow: 0 4px 12px rgba(43, 88, 118, 0.15);
        }

        .title-accent {
            background: linear-gradient(145deg, #e06b3d, #cf5a2c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }

        /* short description about task management */
        .description {
            font-size: 1.3rem;
            color: #2c4053;
            max-width: 650px;
            margin: 1.5rem auto 2.5rem;
            line-height: 1.6;
            background: rgba(255,255,255,0.4);
            padding: 1.2rem 2rem;
            border-radius: 60px;
            backdrop-filter: blur(4px);
            box-shadow: inset 0 1px 4px rgba(255,255,255,0.8), 0 6px 12px rgba(0,0,0,0.02);
        }

        /* button row: Login, About, Help */
        .action-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            margin: 2rem 0 1rem;
        }

        .btn {
            border: none;
            background: white;
            padding: 0.9rem 2.5rem;
            font-size: 1.2rem;
            font-weight: 550;
            border-radius: 50px;
            cursor: pointer;
            transition: 0.2s ease;
            box-shadow: 0 8px 18px -8px rgba(22, 45, 65, 0.15);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(110, 150, 180, 0.2);
            color: #1f3d54;
            text-decoration: none;
        }

        .btn i {
            font-size: 1.1rem;
            color: #537a9a;
        }

        .btn-login {
            background: #2d4f6e;
            color: white;
            border: none;
            box-shadow: 0 12px 24px -10px #2d4f6e80;
        }

        .btn-login i {
            color: white;
        }

        .btn-login:hover {
            background: #1f405d;
            transform: translateY(-4px);
        }

        .btn-about {
            background: #ffffffdd;
            backdrop-filter: blur(4px);
        }

        .btn-about:hover {
            background: white;
            transform: translateY(-4px);
            border-color: #90b8d0;
        }

        .btn-help {
            background: #ffffffdd;
            backdrop-filter: blur(4px);
        }

        .btn-help:hover {
            background: white;
            transform: translateY(-4px);
            border-color: #90b8d0;
        }

        /* example task illustration */
        .mini-demo {
            margin-top: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            color: #2f5570;
            background: #eaf0f6;
            padding: 1rem 2rem;
            border-radius: 100px;
            font-size: 1rem;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
            border: 1px dashed #9bb7cf;
        }

        .mini-demo i {
            background: #2d4f6e;
            color: white;
            border-radius: 50%;
            padding: 0.4rem;
            font-size: 0.8rem;
        }

        .mini-demo span {
            background: white;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        /* footer */
        .foot-note {
            text-align: center;
            font-size: 0.85rem;
            color: #657e94;
            padding: 1.5rem;
            border-top: 1px solid rgba(128, 157, 179, 0.2);
        }

        /* session info */
        .user-greeting {
            background: #2d4f6e;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 40px;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .user-greeting i {
            color: #ffd966;
        }
    </style>
</head>
<body>
    <?php
    // Start session to check if user is logged in
    session_start();
    $is_logged_in = isset($_SESSION['user_id']);
    $username = $is_logged_in ? $_SESSION['username'] : '';
    ?>
    
    <!-- navigation bar -->
    <nav class="navbar">
        <div class="logo-area">
            <i class="fas fa-check-circle logo-icon"></i>
            <span class="logo-text">task.manager</span>
        </div>
        <div class="nav-links">
            <?php if($is_logged_in): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="dashboard.php#tasks">Tasks</a>
                <a href="dashboard.php#calendar">Calendar</a>
            <?php else: ?>
                <a href="#features">Features</a>
                <a href="#pricing">Pricing</a>
            <?php endif; ?>
            <a href="about.html">About</a>
            <a href="help.html">Help</a>
            <?php if($is_logged_in): ?>
                <span class="user-greeting">
                    <i class="fas fa-user"></i> Hi, <?php echo htmlspecialchars($username); ?>
                </span>
            <?php endif; ?>
        </div>
    </nav>

    <main class="main-container">
        <div class="hero-card">
            <!-- Website title -->
            <h1 class="site-title">
                <span class="title-accent">focus</span> · flow
            </h1>
            
            <!-- short description about task management -->
            <div class="description">
                <i class="fas fa-list-check" style="margin-right: 8px; color: #2b5e82;"></i>
                Organize your work and life, one task at a time. 
                Prioritize, track, and celebrate progress — simple, visual, calm.
            </div>

            <!-- Buttons: Login, About, Help (dynamic based on login status) -->
            <div class="action-buttons">
                <?php if($is_logged_in): ?>
                    <a href="dashboard.php" class="btn btn-login">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-login">
                        <i class="fas fa-right-to-bracket"></i> Login
                    </a>
                    <a href="register.php" class="btn btn-about">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                <?php endif; ?>
                
                <a href="about.html" class="btn btn-about">
                    <i class="fas fa-circle-info"></i> About
                </a>
                <a href="help.html" class="btn btn-help">
                    <i class="fas fa-question"></i> Help
                </a>
                
                <?php if($is_logged_in): ?>
                    <a href="logout.php" class="btn btn-help">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php endif; ?>
            </div>

            <!-- tiny extra visual -->
            <div class="mini-demo">
                <i class="fas fa-plus"></i>
                <span>design review</span>
                <i class="fas fa-arrow-right"></i>
                <span>team sync</span>
                <i class="fas fa-arrow-right"></i>
                <span>done  ✅</span>
            </div>
            
            <?php if(isset($_GET['registered'])): ?>
                <div style="margin-top: 20px; padding: 10px; background: #d4edda; color: #155724; border-radius: 50px;">
                    <i class="fas fa-check-circle"></i> Registration successful! Please login.
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['loggedout'])): ?>
                <div style="margin-top: 20px; padding: 10px; background: #d1ecf1; color: #0c5460; border-radius: 50px;">
                    <i class="fas fa-info-circle"></i> You have been logged out successfully.
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="foot-note">
        <span>© task.manager — clarity from chaos</span>
    </footer>
</body>
</html>