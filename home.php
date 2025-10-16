<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SkillPath Finder - Home</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background-color: #f9fafc;
      color: #333;
      line-height: 1.6;
    }

    /* Navbar */
    header {
      background: rgba(25, 118, 210, 0.9);
      color: #fff;
      padding: 15px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    header h1 {
      font-size: 22px;
      font-weight: bold;
    }

    .nav-links a {
      color: #fff;
      margin-left: 25px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .nav-links a:hover {
      color: #ffeb3b;
    }

    /* Hero Video Section */
    .hero-video {
      position: relative;
      width: 100%;
      height: 100vh;
      overflow: hidden;
    }

    .bg-video {
      position: absolute;
      top: 50%;
      left: 50%;
      width: auto;
      height: 100%;
      min-width: 100%;
      min-height: 100%;
      transform: translate(-50%, -50%);
      object-fit: cover;
      z-index: -1;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(25,118,210,0.6);
      z-index: 0;
    }

    .overlay-content {
      position: relative;
      z-index: 1;
      text-align: center;
      color: #fff;
      padding-top: 35vh;
    }

    .overlay-content h2 {
      font-size: 42px;
      margin-bottom: 20px;
    }

    .overlay-content p {
      font-size: 18px;
      margin-bottom: 30px;
    }

    .cta-buttons a {
      display: inline-block;
      padding: 14px 30px;
      margin: 10px;
      background: #ffeb3b;
      color: #000;
      border-radius: 30px;
      font-size: 16px;
      font-weight: bold;
      text-decoration: none;
      transition: 0.3s;
    }

    .cta-buttons a:hover {
      background: #ffc107;
    }

    /* Info Section */
    .info {
      max-width: 1000px;
      margin: 60px auto;
      text-align: center;
      padding: 0 20px;
    }

    .info h3 {
      font-size: 28px;
      margin-bottom: 20px;
      color: #1976D2;
    }

    .info p {
      font-size: 18px;
      color: #555;
    }

    /* Features */
    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      max-width: 1100px;
      margin: 60px auto;
      padding: 0 20px;
    }

    .feature {
      background: #fff;
      padding: 30px 20px;
      border-radius: 12px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.08);
      text-align: center;
      transition: transform 0.3s;
    }

    .feature:hover {
      transform: translateY(-8px);
    }

    .feature h4 {
      font-size: 20px;
      color: #1976D2;
      margin-bottom: 12px;
    }

    .feature p {
      color: #666;
    }

    /* Footer */
    footer {
      background: #1976D2;
      color: #fff;
      padding: 25px 20px;
      text-align: center;
    }

    footer a {
      color: #ffeb3b;
      margin: 0 10px;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <h1>SkillPath Finder</h1>
    <div class="nav-links">
      <a href="index.html">Home</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="login.php">Login</a>
      <a href="admin/admin_login.php">Admin Login</a>
    </div>
  </header>

  
  <section class="hero-video">
    
    <video autoplay muted loop playsinline class="bg-video">
      <source src="AI.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <div class="overlay"></div>
    <div class="overlay-content">
      <h2>Discover Your Career Path</h2>
      <p>Find your ideal future based on your skills and interests</p>
      <div class="cta-buttons">
        <a href="login.php">Take the Quiz</a>
        <a href="login.php">Login</a>
      </div>
    </div>
  </section>

  <!-- Info Section -->
  <section class="info">
    <h3>What is SkillPath Finder?</h3>
    <p>SkillPath Finder helps you explore careers that fit your strengths and passions. 
       Take our quiz to get personalized recommendations, step-by-step roadmaps, 
       and curated resources to grow your skills.</p>
  </section>

  <!-- Features -->
  <section class="features">
    <div class="feature">
      <h4>✨ Personalized Paths</h4>
      <p>Our smart quiz tailors career options to match your skills and interests.</p>
    </div>
    <div class="feature">
      <h4>🛤 Career Roadmaps</h4>
      <p>Step-by-step guidance to help you progress in your chosen career path.</p>
    </div>
    <div class="feature">
      <h4>📚 Learning Resources</h4>
      <p>Curated resources to build the right skills for your future profession.</p>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 SkillPath Finder. All rights reserved.</p>
    <a href="about.php">About Us</a> | 
    <a href="contact.php">Contact</a> | 
    <a href="privacy.php">Privacy Policy</a>
  </footer>
</body>
</html>
