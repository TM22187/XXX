<?php
session_start();

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database connection
$settings_path = __DIR__ . '/settings.php';
if (!file_exists($settings_path)) {
    die("Error: settings.php not found at " . $settings_path);
}
include $settings_path;

// Check user role
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
$isLoggedIn = isset($_SESSION['manager_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xế Shisha Transport</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="homepage.css">
</head>
<body>
    <!-- Menu (Copied and Adapted from 13th Zodiac) -->
    <section class="menu">
        <div class="menu-desktop">
            <div class="menu-logo">Xế Shisha</div>
            <div class="menu-links">
                <a href="homepage.php" class="active">Home</a>
                <?php if (!$isLoggedIn): ?>
                    <a href="about.php">About</a>
                    <a href="service.php">Service</a>
                    <a href="jobs.php">Jobs</a>
                    <a href="partnership.php">Partnership</a>
                <?php elseif ($role === 'admin'): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="schedules.php">Schedules</a>
                    <a href="vehicles.php">Vehicles</a>
                    <a href="alerts.php">Alerts</a>
                <?php elseif ($role === 'driver'): ?>
                    <a href="schedules.php">Schedules</a>
                    <a href="checkpoints.php">Checkpoints</a>
                    <a href="alerts.php">Alerts</a>
                <?php elseif ($role === 'customer'): ?>
                    <a href="orders.php">Orders</a>
                    <a href="checkpoints.php">Checkpoints</a>
                    <a href="customers.php">Customers</a>
                <?php endif; ?>
            </div>
            <div class="menu-login">
                <?php if ($isLoggedIn): ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="menu-mobile">
            <label for="menu-toggle">☰ Menu</label>
            <input type="checkbox" id="menu-toggle" />
            <div class="menu-content">
                <a href="homepage.php">Home</a>
                <?php if (!$isLoggedIn): ?>
                    <a href="about.php">About</a>
                    <a href="service.php">Service</a>
                    <a href="jobs.php">Jobs</a>
                    <a href="partnership.php">Partnership</a>
                <?php elseif ($role === 'admin'): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="schedules.php">Schedules</a>
                    <a href="vehicles.php">Vehicles</a>
                    <a href="alerts.php">Alerts</a>
                <?php elseif ($role === 'driver'): ?>
                    <a href="schedules.php">Schedules</a>
                    <a href="checkpoints.php">Checkpoints</a>
                    <a href="alerts.php">Alerts</a>
                <?php elseif ($role === 'customer'): ?>
                    <a href="orders.php">Orders</a>
                    <a href="checkpoints.php">Checkpoints</a>
                    <a href="customers.php">Customers</a>
                <?php endif; ?>
                <?php if ($isLoggedIn): ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <br><br>

    <!-- Main Intro Section -->
    <section class="intro">
        <h2>Welcome to Xế Shisha Transport</h2>
        <p>Your trusted partner for specialized transport services, featuring real-time tracking, personalized schedules, and optimized deliveries.</p>
        <div class="truck-sections">
            <div class="truck" onclick="showDetails('history')">
                <div class="truck-icon">🚛</div>
                <p>Company History</p>
            </div>
            <div class="truck" onclick="showDetails('values')">
                <div class="truck-icon">🚚</div>
                <p>Company Values</p>
            </div>
            <div class="truck" onclick="showDetails('mission')">
                <div class="truck-icon">🚛</div>
                <p>Company Mission</p>
            </div>
        </div>
    </section>

    <!-- Details Popup -->
    <div id="detailsPopup" class="details-popup">
        <span class="close-btn" onclick="hideDetails()">×</span>
        <p id="popupContent"></p>
    </div>

    <!-- Footer (Copied from 13th Zodiac) -->
    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-top">
                <div class="footer-animation">
                    <div class="content">
                        <div class="planet">
                            <div class="ring"></div>
                            <div class="cover-ring"></div>
                            <div class="spots">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-branding">
                    <h3 class="company-name">XẾ SHISHA</h3>
                    <p class="company-slogan">Delivering Excellence Across Routes</p>
                </div>
                <div class="footer-links-social">
                    <div class="footer-links">
                        <a href="https://docs.google.com/presentation/d/1FI5yieNw_7U3QI5n3RVd1HB-1Bt6ZXr7r9K2qU5JYQI/edit#slide=id.p11" target="_blank">Story</a>
                        <a href="contact.php">Contact Us</a>
                    </div>
                    <div class="footer-social">
                        <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
                        <a href="https://www.tiktok.com" target="_blank"><i class="fab fa-tiktok"></i></a>
                        <a href="https://www.google.com/maps/place/80+P.+Duy+T%C3%A2n,+D%E1%BB%8Bch+V%E1%BB%8Dng+H%E1%BA%ADu,+C%E1%BA%A7u+Gi%E1%BA%A5y,+H%C3%A0+N%E1%BB%99i+100000,+Vietnam/@21.0312628,105.7802205,774m/data=!3m2!1e3!4b1!4m6!3m5!1s0x3135ab4ca80066ab:0x9d59e1241572bf52!8m2!3d21.0312578!4d105.7827954!16s%2Fg%2F11jzp4ww85?entry=ttu&g_ep=EgoyMDI1MDMyNC4wIKXMDSoASAFQAw%3D%3D" target="_blank"><i class="fas fa-map-marker-alt"></i></a>
                    </div>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="footer-bottom">
                <div class="footer-copyright">© 2025 Xế Shisha. All rights reserved.</div>
                <div class="footer-dont-click">
                    <a href="warning.php">Don’t Click <span class="warning-icon">⚠️</span></a>
                </div>
                <div class="footer-to-top">
                    <a href="#top" class="button">
                        <span class="up-arrow">
                            <svg class="svgIcon" viewBox="0 0 384 512">
                                <path d="M214.6 41.4c-12.5-12.5-32.8-12.5-45.3 0l-160 160c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 141.2V448c0 17.7 14.3 32 32 32s32-14.3 32-32V141.2L329.4 246.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-160-160z"></path>
                            </svg>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Show/Hide Details Popup
        function showDetails(type) {
            let content = '';
            if (type === 'history') content = 'Founded in 2025, Xế Shisha started with 5 trucks and now serves nationwide with a focus on efficiency.';
            else if (type === 'values') content = 'Safety, Reliability, Innovation, and Customer Satisfaction drive our operations.';
            else if (type === 'mission') content = 'To connect Vietnam with seamless, specialized transport solutions.';
            document.getElementById('popupContent').innerHTML = content;
            document.getElementById('detailsPopup').style.display = 'block';
        }

        function hideDetails() {
            document.getElementById('detailsPopup').style.display = 'none';
        }

        // Sticky Menu on Scroll
        window.onscroll = function() {stickyRel()};
        let menu = document.querySelector('.menu-desktop');
        let sticky = menu.offsetTop;
        function stickyRel() {
            if (window.pageYOffset > sticky) {
                menu.classList.add('sticky');
            } else {
                menu.classList.remove('sticky');
            }
        }
    </script>
</body>
</html>