<?php
// index.php – simple landing page (no backend logic yet)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CozyShare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root {
            --orange-light: #FFE3C4;
            --orange-main: #FFB366;
            --orange-dark: #E6953B;
            --teal-main: #4DB6AC;
            --teal-dark: #2E8B83;
            --text-dark: #4A3B2A;
            --bg-cream: #FFF7ED;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background-color: var(--bg-cream);
            color: var(--text-dark);
            display: flex;
            min-height: 100vh;
        }

        /* LEFT SIDEBAR */
        .sidebar {
            width: 220px;
            background: linear-gradient(180deg, var(--orange-light), var(--orange-main));
            padding: 24px 16px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }

        .sidebar h2 {
            margin-bottom: 24px;
            font-size: 20px;
        }

        .sidebar a {
            display: block;
            padding: 12px 14px;
            margin-bottom: 10px;
            text-decoration: none;
            color: var(--text-dark);
            border-radius: 10px;
            transition: background 0.2s, transform 0.1s;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.6);
            transform: translateX(4px);
        }

        /* MAIN CONTENT WRAPPER */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* TOP NAV */
        .top-nav {
            background-color: var(--orange-main);
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .logo {
            font-size: 22px;
            font-weight: 600;
        }

        .nav-links a {
            margin-left: 18px;
            text-decoration: none;
            color: var(--text-dark);
            padding: 8px 14px;
            border-radius: 20px;
            transition: background 0.2s;
        }

        .nav-links a:hover {
            background-color: rgba(255,255,255,0.6);
        }

        /* HERO SECTION */
        .hero {
            padding: 60px 40px;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .hero h1 {
            font-size: 40px;
            margin-bottom: 16px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .hero button {
            background-color: var(--teal-main);
            border: none;
            color: white;
            padding: 14px 28px;
            font-size: 16px;
            border-radius: 30px;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .hero button:hover {
            background-color: var(--teal-dark);
            transform: translateY(-2px);
        }

        .hero-card {
            background-color: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .mock-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .mock-img {
            background: linear-gradient(135deg, var(--orange-light), var(--teal-main));
            height: 90px;
            border-radius: 12px;
        }

        /* FOOTER */
        footer {
            padding: 18px;
            text-align: center;
            font-size: 14px;
            opacity: 0.7;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .sidebar {
                display: none;
            }

            .hero {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2>Menu</h2>
        <a href="#">Home</a>
        <a href="#">My Feed</a>
        <a href="#">Albums</a>
        <a href="#">Memories</a>
        <a href="#">Friends</a>
        <a href="#">Settings</a>
    </aside>

    <!-- MAIN AREA -->
    <div class="main">

        <!-- TOP NAV -->
        <nav class="top-nav">
            <div class="logo">CozyShare</div>
            <div class="nav-links">
                <a href="login.php">Explore</a>
                <a href="login.php">Upload</a>
                <a href="login.php">Login</a>
            </div>
        </nav>

        <!-- HERO -->
        <section class="hero">
            <div>
                <h1>A warm place for shared memories</h1>
                <p>
                    CozyShare is a private image-sharing space made just for close friends.
                    Post moments, relive memories, and keep everything intimate, calm,
                    and personal.
                </p>
                <button>Get Started</button>
            </div>

            <div class="hero-card">
                <div class="mock-grid">
                    <div class="mock-img"></div>
                    <div class="mock-img"></div>
                    <div class="mock-img"></div>
                    <div class="mock-img"></div>
                    <div class="mock-img"></div>
                    <div class="mock-img"></div>
                </div>
            </div>
        </section>

        <footer>
            © <?php echo date('Y'); ?> CozyShare · Made for friends
        </footer>
    </div>

</body>
</html>
