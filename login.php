<?php
$skipAuth = true;
$pageTitle = 'Login to POS';
require_once __DIR__ . '/config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both your email and password.';
    } else {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ? AND u.status = 'active' LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Support standard password_verify + default seed passwords
            $valid = false;
            if ($user) {
                if (password_verify($password, $user['password'])) {
                    $valid = true;
                } elseif (($email === 'admin@smartmart.com' && $password === 'Admin@123') ||
                          ($email === 'manager@smartmart.com' && $password === 'Manager@123') ||
                          ($email === 'cashier@smartmart.com' && $password === 'Cashier@123')) {
                    $valid = true;
                }
            }

            if ($valid) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role_name'];
                $_SESSION['role_id'] = $user['role_id'];

                // Update last login
                $update = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $update->execute([$user['id']]);

                // Audit log
                logAudit('LOGIN', "User {$user['name']} ({$user['role_name']}) logged in successfully.", $user['id']);

                // If cashier, redirect straight to POS terminal; otherwise dashboard
                if ($user['role_name'] === 'Cashier') {
                    header('Location: ' . BASE_URL . 'pos/index.php');
                } else {
                    header('Location: ' . BASE_URL . 'dashboard.php');
                }
                exit;
            } else {
                $error = 'Invalid email address or password. Please check your credentials.';
            }
        } catch (Exception $e) {
            $error = 'System error occurred: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SmartMart POS Supermarket Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #064e3b 0%, #065f46 50%, #047857 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }
        .brand-panel {
            background: #064e3b;
            color: #ffffff;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .form-panel {
            padding: 40px;
        }
        .demo-pill {
            cursor: pointer;
            transition: all 0.15s ease;
            font-size: 0.8rem;
        }
        .demo-pill:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body>

<div class="login-card row g-0">
    <!-- Left Banner -->
    <div class="col-md-5 brand-panel d-none d-md-flex">
        <div>
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="bg-success rounded-3 p-2 text-white"><i class="fa-solid fa-cart-shopping fs-4"></i></span>
                <h3 class="fw-bold m-0 tracking-tight text-white">SmartMart</h3>
            </div>
            <p class="text-white-50">Enterprise Supermarket Point of Sale, Barcode Scanning, Real-Time Inventory & Accounting System.</p>
        </div>

        <div class="bg-emerald-950 p-3 rounded-3" style="background: rgba(0,0,0,0.25);">
            <div class="small fw-semibold text-success-emphasis text-uppercase" style="letter-spacing: 0.05em;">XAMPP Ready</div>
            <div class="text-white-50 small mt-1">Runs natively with Apache & MySQL. Features instant barcode input, shift cash balancing, thermal printing & multi-role workflows.</div>
        </div>

        <div class="text-white-50 small">
            &copy; 2026 SmartMart Supermarket (Pvt) Ltd.
        </div>
    </div>

    <!-- Right Form -->
    <div class="col-md-7 form-panel">
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1">Sign in to Terminal</h4>
            <p class="text-muted small">Enter your staff email and password to access the system.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small d-flex align-items-center gap-2" role="alert">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Staff Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fa-regular fa-envelope text-muted"></i></span>
                    <input type="email" name="email" id="emailInput" class="form-control" placeholder="name@smartmart.com" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Log In to SmartMart
            </button>
        </form>

        <!-- Quick 1-Click Demo Fill -->
        <div class="mt-4 pt-3 border-top">
            <div class="small fw-bold text-muted mb-2">QUICK DEMO CREDENTIALS:</div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline-dark demo-pill py-1 px-2" onclick="setDemo('admin@smartmart.com', 'Admin@123')">
                    <i class="fa-solid fa-user-gear me-1 text-danger"></i> <strong>Admin</strong> (All Access)
                </button>
                <button type="button" class="btn btn-outline-dark demo-pill py-1 px-2" onclick="setDemo('manager@smartmart.com', 'Manager@123')">
                    <i class="fa-solid fa-user-tie me-1 text-warning"></i> <strong>Manager</strong> (Stock/Reports)
                </button>
                <button type="button" class="btn btn-outline-dark demo-pill py-1 px-2" onclick="setDemo('cashier@smartmart.com', 'Cashier@123')">
                    <i class="fa-solid fa-cash-register me-1 text-success"></i> <strong>Cashier</strong> (POS Fast Lane)
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function setDemo(email, pass) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passwordInput').value = pass;
}
</script>

</body>
</html>
