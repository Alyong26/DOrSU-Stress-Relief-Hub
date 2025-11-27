<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Features - DSR HUB</title>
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

            <!-- Features Section (Detailed) -->
            <section id="features" class="content-section">
                <div class="features-content">
                    <h2 class="section-title">⭐ Feature Preview</h2>
                    
                    <div class="intro-container">
                        <p class="section-subtitle">Explore calming and empowering features such as:</p>
                    </div>
                    
                    <div class="features-accordion">
                        <div class="feature-item">
                            <button class="feature-header" onclick="toggleFeature(this)">
                                <span class="feature-label">
                                    <span class="feature-emoji">🧘</span>
                                    <span class="feature-name">Guided Relaxation</span>
                                </span>
                                <span class="arrow-icon">▼</span>
                            </button>
                            <div class="feature-details">
                                <p>Short breathing and grounding exercises to help you calm your mind instantly.</p>
                            </div>
                        </div>

                        <div class="feature-item">
                            <button class="feature-header" onclick="toggleFeature(this)">
                                <span class="feature-label">
                                    <span class="feature-emoji">📝</span>
                                    <span class="feature-name">Mood Tracking</span>
                                </span>
                                <span class="arrow-icon">▼</span>
                            </button>
                            <div class="feature-details">
                                <p>Record your feelings and see patterns over time to better understand your emotional health.</p>
                            </div>
                        </div>

                        <div class="feature-item">
                            <button class="feature-header" onclick="toggleFeature(this)">
                                <span class="feature-label">
                                    <span class="feature-emoji">🎮</span>
                                    <span class="feature-name">Journaling</span>
                                </span>
                                <span class="arrow-icon">▼</span>
                            </button>
                            <div class="feature-details">
                                <p>Try journaling your experiences and rants with an interactions designed to ease your stress.</p>
                            </div>
                        </div>

                        <div class="feature-item">
                            <button class="feature-header" onclick="toggleFeature(this)">
                                <span class="feature-label">
                                    <span class="feature-emoji">🤝</span>
                                    <span class="feature-name">Support Resources</span>
                                </span>
                                <span class="arrow-icon">▼</span>
                            </button>
                            <div class="feature-details">
                                <p>Access DORSU's student support channels, wellness tips, and coping strategies.</p>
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

        // Feature accordion toggle function
        function toggleFeature(button) {
            const featureItem = button.parentElement;
            const details = featureItem.querySelector('.feature-details');
            const arrow = button.querySelector('.arrow-icon');
            
            const isOpen = featureItem.classList.contains('active');
            
            // Close all other items
            document.querySelectorAll('.feature-item').forEach(item => {
                if (item !== featureItem) {
                    item.classList.remove('active');
                    item.querySelector('.feature-details').style.maxHeight = null;
                    item.querySelector('.arrow-icon').style.transform = 'rotate(0deg)';
                }
            });
            
            // Toggle current item
            if (isOpen) {
                featureItem.classList.remove('active');
                details.style.maxHeight = null;
                arrow.style.transform = 'rotate(0deg)';
            } else {
                featureItem.classList.add('active');
                details.style.maxHeight = details.scrollHeight + 'px';
                arrow.style.transform = 'rotate(180deg)';
            }
        }
    </script>
</body>
</html>

