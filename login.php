<?php
require_once 'general-library/database.php';
require_once 'include/config.php';

$data = ["emailAddress" => null, "message" => null]; // Default structure

if (isset($_POST['loginUserEmail'])) {
    $result = makeLogin();
    if (!empty($result) && is_array($result)) {
        $data = $result;
    }
} else {
    $data = ["emailAddress" => null, "message" => null];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/general-css.php'); ?>

    <title>Login &bull; Monteza</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background:
                linear-gradient(90deg, rgba(0, 0, 0, 0.25) 0%, rgba(0, 0, 0, 0.45) 100%),
                url('<?php echo WEB_ROOT; ?>assets/images/background/background.jpeg') center center / cover no-repeat fixed;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 32px 6vw;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.28);
        }

        .login-heading {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .login-sub {
            font-size: 13px;
            color: #6B7280;
            margin-bottom: 22px;
        }

        .login-options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 18px;
            font-size: 12.5px;
        }

        .login-remember {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #374151;
            cursor: pointer;
            margin: 0;
        }

        .login-forgot {
            color: #3C865A;
            font-weight: 600;
            text-decoration: none;
        }

        .login-forgot:hover {
            text-decoration: underline;
        }

        .login-footer-note {
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #E5E7EB;
            font-size: 12.5px;
            color: #6B7280;
            line-height: 1.5;
        }

        .login-footer-note strong {
            color: #111827;
            font-weight: 600;
        }

        .login-card .form-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 5px;
        }

        .login-card .form-control {
            height: 40px;
            font-size: 13.5px;
            background-color: #FFFFFF;
            color: #111827;
            border: 1px solid #D1D5DB;
            padding: 8px 14px;
        }

        .login-card .form-control:focus {
            border-color: #3C865A;
            box-shadow: 0 0 0 0.15rem rgba(60, 134, 90, 0.2);
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap .input-left-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #6B7280;
            font-size: 16px;
            pointer-events: none;
        }

        .input-icon-wrap .form-control {
            padding-left: 38px;
        }

        .password-wrap .form-control {
            padding-right: 40px;
        }

        .password-toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6B7280;
            cursor: pointer;
            font-size: 17px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }

        .password-toggle-btn:hover {
            color: #111827;
        }

        .login-error-box {
            background-color: #FEE2E2;
            color: #DC2626;
            border: 1px solid #FECACA;
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 12.5px;
            font-weight: 500;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .login-submit-btn {
            height: 42px;
            font-size: 14px;
            margin-top: 6px;
        }

        @keyframes mobileBgPan {
            0% {
                background-position: 0% 50%;
            }
            37.5% {
                background-position: 100% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            87.5% {
                background-position: 0% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        @media (max-width: 768px) {
            body {
                background-position: 0% 50%;
                animation: mobileBgPan 40s ease-in-out infinite;
            }

            .login-wrapper {
                justify-content: center;
                padding: 20px 16px;
            }

            .login-card {
                padding: 26px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-heading">Welcome back!</div>
            <div class="login-sub">Please sign in to access your dashboard.</div>

            <form id="loginForm" name="formLogin" method="POST">
                <?php if (!empty($data["message"])): ?>
                    <div class="login-error-box">
                        <i class="ph ph-warning-circle" style="font-size: 16px; flex-shrink: 0;"></i>
                        <span><?php echo htmlspecialchars($data["message"]); ?></span>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label" for="email">Email Address / Mobile Number</label>
                    <div class="input-icon-wrap">
                        <i class="ph ph-envelope-simple input-left-icon"></i>
                        <input type="text" class="form-control" name="loginUserEmail" id="email"
                            value="<?php echo htmlspecialchars($data["emailAddress"] ?? ''); ?>"
                            placeholder="Enter email address or mobile number" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-icon-wrap password-wrap">
                        <i class="ph ph-lock input-left-icon"></i>
                        <input type="password" class="form-control" name="loginUserPassword" id="password"
                            placeholder="Enter password" required>
                        <button type="button" class="password-toggle-btn" id="togglePasswordBtn" aria-label="Toggle password visibility">
                            <i class="ph ph-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="login-options-row">
                    <label class="login-remember" for="rememberMe">
                        <input type="checkbox" class="form-check-input m-0" id="rememberMe" name="rememberMe">
                        <span>Remember me</span>
                    </label>
                    <a href="javascript:void(0);" class="login-forgot">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-success w-100 login-submit-btn">
                    <span>Sign In</span>
                </button>
            </form>

            <div class="login-footer-note">
                <div>Access Request?</div>
                <div><strong>Contact the System Administrator</strong></div>
            </div>
        </div>
    </div>

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/general-js.php'); ?>
    <script>
        (function () {
            const pwdInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            toggleBtn.addEventListener('click', function () {
                const isHidden = pwdInput.type === 'password';
                pwdInput.type = isHidden ? 'text' : 'password';
                toggleIcon.className = isHidden ? 'ph ph-eye-slash' : 'ph ph-eye';
            });
        })();
    </script>
</body>

</html>
