<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - DSR HUB</title>
    <link rel="icon" href="pictures/logo.png" type="image/png">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Navigation Header -->
            <header class="nav-header">
                <div class="header-logo">
                    <img src="pictures/logo.png" alt="DSR HUB Logo" class="header-logo-image">
                    <div class="header-logo-text">
                        <h1 class="header-logo-title">DSR HUB</h1>
                        <p class="header-logo-subtitle">DOrSU Stress Relief Hub</p>
                    </div>
                </div>
                <nav class="navigation">
                    <a href="index.php" class="nav-link">Home</a>
                    <a href="about.php" class="nav-link">About</a>
                    <a href="features.php" class="nav-link">Features</a>
                    <a href="contact.php" class="nav-link">Contact</a>
                    <a href="login.php" class="nav-link nav-link-login">Login</a>
                    <a href="signup.php" class="nav-link nav-link-signup">Sign Up</a>
                </nav>
            </header>

            <!-- Contact Section -->
            <section id="contact" class="content-section">
                <div class="contact-content">
                    <h2 class="section-title">📞 Contact Us</h2>
                    
                    <div class="intro-container">
                        <p class="section-subtitle">Get in touch with us. We're here to help and support you.</p>
                    </div>

                    <div class="contact-main-layout">
                        <div class="contact-message">
                            <h3 class="contact-message-title">We're Here for You</h3>
                            <p class="contact-message-text">
                                The DSR HUB team is committed to supporting your mental health and well-being. Whether you have questions, need assistance, or want to learn more about our services, don't hesitate to reach out. We're available to help you navigate your wellness journey.
                            </p>
                            <p class="contact-message-text">
                                For urgent mental health concerns, please contact the crisis hotline or seek immediate professional help. Your well-being is our priority.
                            </p>
                        </div>

                        <div class="contact-info-container">
                            <div class="contact-card">
                                <div class="contact-icon">
                                    <img src="pictures/communication.png" alt="Email" class="contact-icon-image">
                                </div>
                                <h3 class="contact-card-title">Email</h3>
                                <p class="contact-card-text">
                                    <a href="mailto:gctc.doscst@dorsu.edu.ph" class="contact-link">gctc.doscst@dorsu.edu.ph</a>
                                </p>
                            </div>

                            <div class="contact-card">
                                <div class="contact-icon">
                                    <img src="pictures/phone-call.png" alt="Phone" class="contact-icon-image">
                                </div>
                                <h3 class="contact-card-title">Phone</h3>
                                <p class="contact-card-text">
                                    <a href="tel:09683835744" class="contact-link">0968 383 5744</a>
                                </p>
                            </div>

                            <div class="contact-card">
                                <div class="contact-icon">
                                    <img src="pictures/facebook.png" alt="Facebook" class="contact-icon-image">
                                </div>
                                <h3 class="contact-card-title">Facebook</h3>
                                <p class="contact-card-text">
                                    <a href="https://www.facebook.com/OSCD.DOrSU" target="_blank" class="contact-link">OSCD.DOrSU</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-location-container">
                        <div class="contact-card location-card">
                            <div class="contact-icon">📍</div>
                            <h3 class="contact-card-title">Location</h3>
                            <p class="contact-card-text">Guang-guang, Mati City, Davao Oriental</p>
                            <div class="map-placeholder">
                                <iframe 
                                    src="https://www.google.com/maps?q=Davao+Oriental+State+University+Guang-guang+Mati+City+Davao+Oriental+Philippines&output=embed" 
                                    width="100%" 
                                    height="400" 
                                    style="border:0; border-radius: 15px;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade"
                                    title="DOrSU Location - Guang-guang, Mati City, Davao Oriental">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column footer-left">
                <div class="footer-logo">
                    <img src="pictures/logo.png" alt="DSR HUB Logo" class="footer-logo-image">
                    <h3 class="footer-logo-text">DSR HUB</h3>
                </div>
                <p class="footer-tagline">A safe space for DOrSU students.</p>
            </div>

            <div class="footer-column footer-middle">
                <h4 class="footer-title">Features</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="features.php">Mood Check</a></li>
                    <li><a href="features.php">Quotes</a></li>
                    <li><a href="features.php">Forum</a></li>
                    <li><a href="features.php">Breathing Exercises</a></li>
                </ul>
            </div>

            <div class="footer-column footer-right">
                <h4 class="footer-title">Support & Contact</h4>
                <p class="footer-text">Office of Student Counseling and Development OSCD</p>
                <p class="footer-text">(Davao Oriental State University)</p>
                <p class="footer-text">Mental health hotline numbers</p>
                <p class="footer-text">
                    <a href="mailto:support@dsrhub.edu.ph" class="footer-link">Email: support@dsrhub.edu.ph</a>
                </p>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copyright">© 2025 DOrSU Stress Relief Hub</p>
            <p class="footer-quote">"You matter more than you know."</p>
        </div>
    </footer>

    <script>
        // Background gradient follows mouse and dynamic font color
        document.addEventListener('mousemove', (e) => {
            const x = (e.clientX / window.innerWidth) * 100;
            const y = (e.clientY / window.innerHeight) * 100;
            document.documentElement.style.setProperty('--mouse-x', `${x}%`);
            document.documentElement.style.setProperty('--mouse-y', `${y}%`);
            
            // Dynamic font color based on mouse position
            const intensityX = x / 100;
            const intensityY = y / 100;
            
            // Create color variation (base #FFD3D5 - light pink/white with variations)
            const baseR = 255;
            const baseG = 211;
            const baseB = 213;
            
            // Vary color slightly based on mouse position (lighter/darker white shades)
            const variation = 30;
            const newR = Math.max(200, Math.min(255, baseR + (intensityX - 0.5) * variation));
            const newG = Math.max(180, Math.min(255, baseG + (intensityY - 0.5) * variation));
            const newB = Math.max(200, Math.min(255, baseB + ((intensityX + intensityY) / 2 - 0.5) * variation));
            
            const dynamicColor = `rgb(${Math.round(newR)}, ${Math.round(newG)}, ${Math.round(newB)})`;
            document.documentElement.style.setProperty('--dynamic-text-color', dynamicColor);
        });
    </script>
</body>
</html>

