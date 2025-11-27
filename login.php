<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DSR HUB</title>
    <link rel="icon" href="pictures/logo.png" type="image/png">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body>
    <div class="login-container">
        <a href="index.php" class="back-button">← Back to Home</a>
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Welcome Back</h1>
                <p class="login-subtitle">Login to your DSR HUB account</p>
            </div>

            <form class="login-form" id="loginForm">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" required autocomplete="username email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                    <div class="password-toggle">
                        <button type="button" id="togglePassword" class="toggle-btn">Show</button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="rememberMe" name="rememberMe">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-password" id="forgotPasswordLink">Forgot password?</a>
                </div>

                <button type="submit" class="submit-btn">Login</button>
            </form>

            <div class="divider">
                <span>OR</span>
            </div>

            <button type="button" class="google-btn" id="googleSignInBtn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Continue with Google
            </button>

            <p class="signup-link">
                Don't have an account? <a href="signup.php">Sign up here</a>
            </p>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- Forgot Password Modal -->
    <div class="modal-overlay" id="forgotPasswordModal">
        <div class="modal-content forgot-password-modal">
            <button class="modal-close" id="closeForgotPasswordModal">&times;</button>
            <div class="forgot-header">
                <h2>Reset Password</h2>
                <p>We'll send a one-time password (OTP) to your email.</p>
            </div>
            
            <form id="requestResetForm" class="forgot-form">
                <div class="form-group">
                    <label for="accountType">Account Type</label>
                    <select id="accountType" required>
                        <option value="user">Student</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="resetEmail">Email Address</label>
                    <input type="email" id="resetEmail" placeholder="you@example.com" required>
                </div>
                <button type="submit" class="btn-primary" id="sendOtpBtn">Send OTP</button>
            </form>
            
            <div id="verificationSection" class="verification-section hidden">
                <p class="info-text">We've emailed an OTP to <strong id="targetEmailLabel"></strong>. Enter it below along with your new password.</p>
                <form id="verifyResetForm" class="forgot-form">
                    <div class="form-group">
                        <label for="otpCode">OTP</label>
                        <input type="text" id="otpCode" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit OTP" required>
                    </div>
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" placeholder="New password" required>
                        <div class="password-toggle">
                            <button type="button" id="toggleNewPassword" class="toggle-btn">Show</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirmNewPassword">Confirm New Password</label>
                        <input type="password" id="confirmNewPassword" placeholder="Confirm new password" required>
                        <div class="password-toggle">
                            <button type="button" id="toggleConfirmNewPassword" class="toggle-btn">Show</button>
                        </div>
                        <small class="helper-text">Must be at least 9 characters with an uppercase letter, number, and symbol.</small>
                    </div>
                    <button type="submit" class="btn-primary" id="resetPasswordBtn">Reset Password</button>
                    <button type="button" class="btn-secondary" id="resendOtpBtn">Resend OTP</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Get Google Client ID from PHP
        (async function() {
            try {
                const response = await fetch('config/get-google-client-id.php');
                const data = await response.json();
                if (data.clientId && data.clientId !== 'YOUR_GOOGLE_CLIENT_ID_HERE') {
                    window.GOOGLE_CLIENT_ID = data.clientId;
                }
            } catch (error) {
                console.error('Failed to load Google Client ID:', error);
            }
        })();
    </script>
    <script src="js/api.js"></script>
    <script src="js/toast.js"></script>
    <script src="js/login.js"></script>
    <script src="js/forgot-password.js"></script>
</body>
</html>

