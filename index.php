<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard_p.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Finance Tracker - Take Control of Your Money</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --bg: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #475569;
            --card-bg: #ffffff;
            --border: #e2e8f0;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        body {
            background-color: var(--bg);
            color: var(--text-main);
            overflow-x: hidden;
            line-height: 1.6;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo img {
            width: 32px;
            height: 32px;
        }
        .nav-links a {
            color: var(--text-main);
            text-decoration: none;
            margin-left: 2rem;
            font-weight: 600;
            transition: color 0.3s;
        }
        .nav-links a:hover {
            color: var(--primary);
        }
        .nav-links a.btn {
            background-color: var(--primary);
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            color: white;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
        }
        .nav-links a.btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
        }
        .hero {
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 8rem 5% 4rem;
            background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
            position: relative;
        }
        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            color: var(--text-main);
        }
        .hero h1 span {
            color: var(--primary);
        }
        .hero p {
            font-size: 1.25rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
            max-width: 800px;
        }
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        .cta-btn {
            padding: 1rem 2.5rem;
            border-radius: 8px;
            font-size: 1.125rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .cta-primary {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        }
        .cta-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.3);
            background-color: var(--primary-hover);
        }
        .cta-secondary {
            background-color: white;
            color: var(--text-main);
            border: 1px solid var(--border);
        }
        .cta-secondary:hover {
            background-color: #f1f5f9;
            transform: translateY(-3px);
        }

        .section-container {
            padding: 5rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        .section-header h2 {
            font-size: 2.5rem;
            color: var(--text-main);
            margin-bottom: 1rem;
        }
        .section-header p {
            font-size: 1.1rem;
            color: var(--text-muted);
        }

        /* Project Details Grid */
        .project-details {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-bottom: 5rem;
            border: 1px solid var(--border);
        }
        .project-details h3 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }
        .project-details p {
            margin-bottom: 1.5rem;
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        /* Developer Profile */
        .dev-profile {
            display: flex;
            flex-wrap: wrap;
            gap: 3rem;
            background: linear-gradient(135deg, #ffffff, #f1f5f9);
            border-radius: 20px;
            padding: 4rem 3rem;
            border: 1px solid var(--border);
            box-shadow: 0 15px 40px rgba(0,0,0,0.04);
            align-items: center;
        }
        .dev-info {
            flex: 1;
            min-width: 300px;
        }
        .dev-info h2 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .dev-info h4 {
            color: var(--primary);
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        .dev-info p {
            color: var(--text-muted);
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }
        .skills-container {
            flex: 1;
            min-width: 300px;
        }
        .skills-container h3 {
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        .skills-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .skill-tag {
            background: var(--bg);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 500;
            color: var(--text-main);
            transition: all 0.3s;
        }
        .skill-tag:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .footer {
            text-align: center;
            padding: 3rem;
            background: white;
            color: var(--text-muted);
            border-top: 1px solid var(--border);
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .dev-profile { padding: 2rem; }
            .project-details { padding: 2rem; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path>
                <path d="M12 6v2"></path>
                <path d="M12 16v2"></path>
            </svg>
            FinanceTracker
        </a>
        <div class="nav-links">
            <a href="login.php">Login</a>
            <a href="signup.php" class="btn">Sign Up</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Master Your Money.<br><span>Simplify Your Life.</span></h1>
        <p>A comprehensive, fully-responsive personal finance tracking solution designed for students and professionals. Manage custom accounts, track real-time budgets, and visualize your spending instantly.</p>
        <div class="cta-buttons">
            <a href="signup.php" class="cta-btn cta-primary">Get Started Now</a>
            <a href="#about" class="cta-btn cta-secondary">Read More</a>
        </div>
    </section>

    <div class="section-container" id="about">
        <div class="project-details">
            <h3>About This Project</h3>
            <p>
                The Personal Finance Tracker is a minor web project assigned for my BCA 4th semester curriculum. The core objective of this application is to demonstrate software engineering fundamentals, database management systems (DBMS), web testing, and the capability to build robust, bug-free web architectures from scratch.
            </p>
            <p>
                Unlike basic ledger systems, this application offers an intuitive dashboard powered by modern glassmorphic UI elements and responsive design principles. It features custom account creations, dynamic Chart.js data visualizations for income versus expenses, and a sophisticated budget reset mechanism. Security is paramount, employing robust session management and data export capabilities (CSV) so users always have control over their financial records.
            </p>
            <p>
                The platform is built using PHP and MySQL on the backend with vanilla HTML, CSS, and JavaScript on the frontend—proving that powerful, premium-feeling applications can be engineered without heavy frameworks. Every line of code is optimized for maximum performance, minimal bugs, and a seamless user experience.
            </p>
        </div>

        <div class="dev-profile">
            <div class="dev-info">
                <h2>Satabda Gogoi</h2>
                <h4>BCA Student, 4th Semester & Full-Stack Developer</h4>
                <p>
                    I am a passionate software engineer currently pursuing my Bachelor of Computer Applications. I thrive on solving complex architectural problems, writing clean code, and building applications that make a real-world impact. Beyond web development, I am deeply invested in algorithmic problem solving and cloud infrastructure.
                </p>
                <p>
                    <strong>Currently:</strong> Expanding my data structures & algorithms expertise with 50+ LeetCode problems solved and counting!
                </p>
            </div>
            
            <div class="skills-container">
                <h3>Technical Arsenal</h3>
                <div class="skills-tags">
                    <span class="skill-tag">MERN Stack</span>
                    <span class="skill-tag">Next.js</span>
                    <span class="skill-tag">PHP</span>
                    <span class="skill-tag">PostgreSQL</span>
                    <span class="skill-tag">MySQL</span>
                    <span class="skill-tag">Redis</span>
                    <span class="skill-tag">Python</span>
                    <span class="skill-tag">Git & GitHub</span>
                    <span class="skill-tag">CI/CD</span>
                    <span class="skill-tag">Docker</span>
                    <span class="skill-tag">AWS</span>
                    <span class="skill-tag">Linux</span>
                    <span class="skill-tag">Data Structures</span>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 Developed by Satabda Gogoi. All rights reserved.</p>
    </footer>

</body>
</html>
