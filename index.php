<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --nav-color: #212529;
            --color: #a8a9b4;
            --color-default: #fff;
            --nav-hover-color: #34bf49;
            --nav-mobile-background-color: #ffffff;
            --nav-dropdown-background-color: #ffffff;
            --nav-dropdown-color: #212529;
            --nav-dropdown-hover-color: #34bf49;
            --background-color: #ffffff;
            --default-color: #212529;
            --heading-color: #2d465e;
            --accent-color: #34bf49;
            --surface-color: #ffffff;
            --contrast-color: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

    
        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            padding: 20px;
        }

        .welcome-text {
            color: white;
            margin-bottom: 40px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .welcome-text h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .welcome-text p {
            font-size: 1.5rem;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: var(--surface-color);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
            position: relative;
            animation: modalIn 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            transform: translateY(20px);
            opacity: 0;
            animation-fill-mode: forwards;
            border: 1px solid rgba(33, 37, 41, 0.08);
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            background: var(--accent-color);
            color: var(--contrast-color);
            padding: 30px 25px;
            text-align: center;
            position: relative;
        }

        .modal-header h2 {
            font-size: 2.1rem;
            margin-bottom: 12px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .modal-header p {
            font-size: 1.05rem;
            opacity: 0.9;
            max-width: 85%;
            margin: 0 auto;
            font-weight: 400;
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            color: var(--contrast-color);
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 35px 30px 25px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--nav-dropdown-color);
            font-size: 1rem;
            text-align: left;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color);
            font-size: 18px;
        }

        .input-with-icon input {
            width: 100%;
            padding: 16px 16px 16px 52px;
            border: 2px solid #e6e6e9;
            border-radius: 14px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: var(--surface-color);
            color: var(--nav-color);
            box-shadow: 0 2px 8px rgba(33, 37, 41, 0.04);
        }

        .input-with-icon input:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 4px rgba(52, 191, 73, 0.15);
        }

        .input-with-icon input::placeholder {
            color: var(--color);
            opacity: 0.8;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--accent-color);
            color: var(--contrast-color);
            box-shadow: 0 4px 14px rgba(52, 191, 73, 0.3);
            margin-top: 15px;
        }

        .submit-btn:hover {
            background: #2daa3f;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(52, 191, 73, 0.4);
        }

        .submit-btn:disabled {
            background: #a8a9b4;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .footer_1 {
            text-align: center;
            padding: 22px 20px;
            background: var(--nav-mobile-background-color);
            border-top: 1px solid rgba(33, 37, 41, 0.08);
            font-size: 14px;
            color: var(--color);
            line-height: 1.6;
        }

        .footer_1 a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .footer_1 a:hover {
            color: #2daa3f;
            text-decoration: underline;
        }

        .error-message {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 10px;
            display: none;
            padding-left: 8px;
            font-weight: 500;
            text-align: left;
        }

        .loader {
            display: none;
            width: 22px;
            height: 22px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

    </style>
</head>

<body>
    <div class="modal" id="emailModal">
        <div class="modal-content">
            <div class="modal-header">
                <button class="close-btn" id="closeBtn">
                    <i class="fas fa-times"></i>
                </button>
                <h2>Welcome Back!</h2>
                <p>Enter your email to access your account</p>
            </div>

            <div class="modal-body">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" placeholder="your.email@example.com" autocomplete="off">
                    </div>
                    <div class="error-message" id="errorMessage">
                        Please enter a valid email address
                    </div>
                </div>

                <button class="submit-btn" id="submitBtn">
                    <div class="loader" id="loader"></div>
                    <span>Continue</span>
                </button>
            </div>

            <div class="footer_1">
                By continuing, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const emailModal = document.getElementById('emailModal');
            const emailInput = document.getElementById('email');
            const submitBtn = document.getElementById('submitBtn');
            const closeBtn = document.getElementById('closeBtn');
            const errorMessage = document.getElementById('errorMessage');
            const loader = document.getElementById('loader');

            // Show modal immediately
            setTimeout(() => {
                emailModal.style.display = 'flex';
                emailInput.focus();
            }, 1000);

            // Validate email function
            function isValidEmail(email) {
                const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                return re.test(String(email).toLowerCase());
            }

            // Handle submit button click
            submitBtn.addEventListener('click', function () {
                const email = emailInput.value.trim();

                if (!isValidEmail(email)) {
                    errorMessage.style.display = 'block';
                    emailInput.focus();

                    // Shake animation for error
                    emailModal.animate([
                        { transform: 'translateX(0)' },
                        { transform: 'translateX(-10px)' },
                        { transform: 'translateX(10px)' },
                        { transform: 'translateX(0)' }
                    ], {
                        duration: 400,
                        iterations: 1
                    });

                    return;
                }

                // Clear error and show loading
                errorMessage.style.display = 'none';
                loader.style.display = 'block';
                submitBtn.querySelector('span').textContent = 'Processing...';
                submitBtn.disabled = true;

                // Simulate API call to check user
                setTimeout(function () {
                    // In a real app, this would be your fetch call to check_user.php
                    const userExists = Math.random() > 0.5; // Random for demo

                    loader.style.display = 'none';
                    submitBtn.querySelector('span').textContent = 'Continue';
                    submitBtn.disabled = false;

                    if (userExists) {
                        // Redirect to login page in real app
                        window.location.href = 'login.php?email=' + encodeURIComponent(email);
                    } else {
                        // Redirect to popup page in real app
                        window.location.href = 'popup.php?email=' + encodeURIComponent(email);
                    }
                }, 1500);
            });

            // Handle close button
            closeBtn.addEventListener('click', function () {
                emailModal.style.display = 'none';
                alert('You need to enter your email to access the service');
            });

            // Validate on input change
            emailInput.addEventListener('input', function () {
                if (isValidEmail(emailInput.value.trim())) {
                    errorMessage.style.display = 'none';
                }
            });

            // Submit on Enter key
            emailInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    submitBtn.click();
                }
            });
        });
    </script>
</body>

</html>