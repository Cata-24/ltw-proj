<?php
require_once('../drawables/general.draw.php');
function drawAuth($typeMethod) { ?>
    <!DOCTYPE html>
        <html>
            <head>
                <link rel="stylesheet" href="../css/auth.css">
                <title>Authentication</title>
            </head>

            <body>
                <?php
                    if ($typeMethod == "login") drawLogin();
                    else drawRegister();
                ?>
                <?php drawMessage(); ?>
            </body>
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    const message = document.querySelector('.message');

                    if (message && (message.classList.contains('success') || message.classList.contains('error'))) {
                    setTimeout(() => {
                        message.style.opacity = '0'; 
                        setTimeout(() => {
                            message.style.display = 'none';
                        }, 1000);
                    }, 5000); 
                }
                });
            </script>
        </html>
<?php } ?>

<?php function drawLogin() { ?>
    <div id="login-page" class="main-div">
    <h3>Login</h3>
    <form id="auth" method="post" action="/../action/check_auth.php">
                <label id="email">
                    Email: <input name="email" type="email" placeholder="Enter your email" required>
                </label>
                <label id="pass">
                    Password: <input name="pass" type="password" placeholder="Enter your password" required>
                </label>
                <div id="button-wrap"><button type="submit">Login</button></div>
                <p>Don't have an account? <a href="/../viewer/index.php?id=register">Register</a></p>
            </form>
    </div>
<?php } ?>

<?php function drawRegister() { ?>
    <div id="register-page" class="main-div">
                    <h3>Register</h3>
            <form id="auth" method="post" action="/../action/check_register.php">

                <div id="name-wrap">
                <label id="name">
                    First Name: <input name="firstName" type="text" placeholder="Enter your name" required>
                </label>
                </div>

                <div id="lname-wrap">
                <label id="lname">
                    Last Name: <input name="lastName" type="text" placeholder="Enter your last name" required>
                </label>
                </div>

                <div id="name-wrap">
                <label id="email">
                    Email: <input name="email" type="email" placeholder="Enter your email" required>
                </label>
                </div>

                <div id="lname-wrap">
                <label id="pass">
                    Password: <input name="pass" type="password" placeholder="Enter your password" required>
                </label>
                </div>

                <label id="phone">
                    Username: <input type="text" name="username" placeholder="My_username" required>
                </label>

                <label id="phone">
                    Phone number: <input type="tel" name="phone" placeholder="912 345 678" required>
                </label>

                <div id="button-wrap"><button type="submit">Register</button></div>

            </form>

            <p>Already have an account? <a href="/../viewer/index.php">Login</a></p>
            
            
                </div>
<?php } ?>
