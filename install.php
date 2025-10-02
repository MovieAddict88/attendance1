<?php

// Installation script for Student Attendance Manager

// --- STAGE 1: Pre-flight checks ---
$errors = [];
$success = false;
$config_file = 'config/config.php';

// Check if already installed
if (file_exists($config_file)) {
    $errors[] = "Application is already installed. Please remove 'config/config.php' to reinstall.";
}

// Check for required extensions
if (!extension_loaded('pdo_mysql')) {
    $errors[] = "The 'pdo_mysql' PHP extension is required but not enabled.";
}

// --- STAGE 2: Handle form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)) {
    // Sanitize and validate inputs
    // Using trim and direct access instead of deprecated FILTER_SANITIZE_STRING.
    // Passwords are not trimmed.
    $db_host = trim($_POST['db_host'] ?? '');
    $db_name = trim($_POST['db_name'] ?? '');
    $db_user = trim($_POST['db_user'] ?? '');
    $db_pass = $_POST['db_pass'] ?? '';
    $admin_email = filter_input(INPUT_POST, 'admin_email', FILTER_VALIDATE_EMAIL);
    $admin_password = trim($_POST['admin_password'] ?? '');

    if (!$db_host || !$db_name || !$db_user || !$admin_email || !$admin_password) {
        $errors[] = "Please fill in all required fields.";
    } else {
        // --- STAGE 3: Database Connection & Setup ---
        try {
            $dsn = "mysql:host={$db_host};dbname={$db_name}";
            $pdo = new PDO($dsn, $db_user, $db_pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            // --- STAGE 4: Create config file ---
            if (!is_dir('config')) {
                mkdir('config', 0755, true);
            }
            $config_content = "<?php\n\n";
            $config_content .= "define('DB_HOST', '{$db_host}');\n";
            $config_content .= "define('DB_NAME', '{$db_name}');\n";
            $config_content .= "define('DB_USER', '{$db_user}');\n";
            $config_content .= "define('DB_PASS', '{$db_pass}');\n";
            file_put_contents($config_file, $config_content);

            // --- STAGE 5: Create database tables ---
            $sql = file_get_contents('database/schema.sql');
            $pdo->exec($sql);

            // --- STAGE 6: Create admin user ---
            $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'admin')");
            $stmt->execute([$admin_email, $hashed_password]);

            $success = true;

        } catch (PDOException $e) {
            $errors[] = "Database connection failed: " . $e->getMessage();
            // Clean up config file if it was created
            if (file_exists($config_file)) {
                unlink($config_file);
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance Manager - Installation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .installer-container { max-width: 600px; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="container installer-container">
        <div class="card">
            <div class="card-header text-center">
                <h3>Student Attendance Manager Installation</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo $error; ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <h4 class="alert-heading">Installation Successful!</h4>
                        <p>The application has been installed successfully. The admin account has been created.</p>
                        <hr>
                        <p class="mb-0">For security, please <strong>delete this 'install.php' file</strong> now.</p>
                    </div>
                    <a href="public/index.php" class="btn btn-primary w-100">Go to Login</a>
                <?php else: ?>
                    <form action="install.php" method="POST">
                        <h5>Database Configuration</h5>
                        <hr>
                        <div class="mb-3">
                            <label for="db_host" class="form-label">Database Host</label>
                            <input type="text" class="form-control" id="db_host" name="db_host" value="127.0.0.1" required>
                        </div>
                        <div class="mb-3">
                            <label for="db_name" class="form-label">Database Name</label>
                            <input type="text" class="form-control" id="db_name" name="db_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="db_user" class="form-label">Database Username</label>
                            <input type="text" class="form-control" id="db_user" name="db_user" required>
                        </div>
                        <div class="mb-3">
                            <label for="db_pass" class="form-label">Database Password</label>
                            <input type="password" class="form-control" id="db_pass" name="db_pass">
                        </div>

                        <h5 class="mt-4">Administrator Account</h5>
                        <hr>
                        <div class="mb-3">
                            <label for="admin_email" class="form-label">Admin Email</label>
                            <input type="email" class="form-control" id="admin_email" name="admin_email" required>
                        </div>
                        <div class="mb-3">
                            <label for="admin_password" class="form-label">Admin Password</label>
                            <input type="password" class="form-control" id="admin_password" name="admin_password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-3" <?php if (!empty($errors) && !$success) echo 'disabled'; ?>>Install Now</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>