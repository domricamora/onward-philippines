<?php
require_once __DIR__ . '/system/lib/Auth.php';

Auth::start();

$serverName = 'localhost';
$defaultUser = 'jeakadpz_admin';
$defaultPass = 'V!d--$-l$yxU';
$defaultDatabase = 'jeakadpz_gohDb';

$httpHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$serverAddr = (string) ($_SERVER['SERVER_ADDR'] ?? '');
$remoteAddr = (string) ($_SERVER['REMOTE_ADDR'] ?? '');

$isLocalEnvironment =
    $httpHost === 'localhost'
    || $httpHost === '127.0.0.1'
    || strpos($httpHost, 'localhost:') === 0
    || strpos($httpHost, '127.0.0.1:') === 0
    || $serverAddr === '127.0.0.1'
    || $serverAddr === '::1'
    || $remoteAddr === '127.0.0.1'
    || $remoteAddr === '::1';

if ($isLocalEnvironment) {
    $defaultUser = 'root';
    $defaultPass = '';
    $defaultDatabase = 'gofdb';
}

$host = getenv('DB_HOST') ?: $serverName;
$user = getenv('DB_USER') ?: $defaultUser;
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : $defaultPass;
$dbname = getenv('DB_NAME') ?: $defaultDatabase;

$errorMessage = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exception) {
    error_log('Login database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection error.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputUsername = trim($_POST['username'] ?? '');
    $inputPassword = (string) ($_POST['password'] ?? '');

    $statement = $pdo->prepare(
        'SELECT password, fullName, employeeId, username, userLevel, dateRegistered, position, currentId
         FROM employeetbl
         WHERE username = :username
         LIMIT 1'
    );
    $statement->execute(['username' => $inputUsername]);
    $account = $statement->fetch(PDO::FETCH_ASSOC);

    if ($account && password_verify($inputPassword, $account['password'])) {
        Auth::login([
            'employeeId' => $account['employeeId'],
            'username' => $account['username'],
            'fullName' => $account['fullName'],
            'userLevel' => $account['userLevel'],
            'dateRegistered' => $account['dateRegistered'],
            'position' => $account['position'],
            'currentId' => $account['currentId'],
        ]);

        date_default_timezone_set('Asia/Manila');
        $logStatement = $pdo->prepare(
            'INSERT INTO systemlog (date, time, name, action) VALUES (:date, :time, :name, :action)'
        );
        $logStatement->execute([
            'date' => date('m/d/Y'),
            'time' => date('H:i:s'),
            'name' => $account['fullName'],
            'action' => 'Logged In',
        ]);

        header('Location: system/index.php');
        exit;
    }

    $errorMessage = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Onward Philippines | Login</title>
    <link rel="icon" type="image/x-icon" href="images/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Onward Philippines | Login Page">
    <meta name="author" content="We.Connect">
    <meta name="description" content="Onward Philippines System Login Page.">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" integrity="sha256-Qsx5lrStHZyR9REqhUF8iQt73X06c8LGIUPzpOhwRrI=" crossorigin="anonymous">
    <link rel="stylesheet" href="admin/dist/css/adminlte.css">
    <style>
        :root {
            --op-red: #6d0b12;
            --op-red-dark: #3d0409;
            --op-blue: #0a3f86;
            --op-cream: rgba(255, 251, 244, 0.94);
            --op-ink: #1b2230;
        }

        body.login-page {
            min-height: 100vh;
            margin: 0;
            font-family: "Source Sans 3", sans-serif;
            background:
                linear-gradient(135deg, rgba(10, 63, 134, 0.92), rgba(61, 4, 9, 0.92)),
                url("images/bg.png") center/cover no-repeat fixed;
            color: var(--op-ink);
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, 420px);
            align-items: stretch;
        }

        .login-brand {
            display: flex;
            align-items: flex-end;
            padding: 3rem;
        }

        .brand-panel {
            max-width: 560px;
            color: #fff;
        }

        .brand-mark {
            width: 110px;
            height: 110px;
            object-fit: contain;
            margin-bottom: 1.25rem;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.12);
            padding: 1rem;
            backdrop-filter: blur(10px);
        }

        .brand-title {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.5rem);
            line-height: 0.95;
            font-weight: 900;
            letter-spacing: 0.04em;
        }

        .brand-subtitle {
            margin-top: 1rem;
            max-width: 34rem;
            font-size: 1.05rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.82);
        }

        .login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(8px);
        }

        .login-card {
            width: 100%;
            border: 0;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(8, 17, 36, 0.28);
            background: var(--op-cream);
        }

        .login-card-body {
            padding: 2.25rem;
        }

        .login-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.8rem;
            border-radius: 999px;
            background: rgba(10, 63, 134, 0.1);
            color: var(--op-blue);
            font-size: 0.9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .login-title {
            margin: 1rem 0 0.25rem;
            font-size: 2rem;
            font-weight: 800;
            color: var(--op-red-dark);
        }

        .login-copy {
            margin: 0 0 1.5rem;
            color: #4f5968;
            font-size: 1rem;
        }

        .login-form {
            display: grid;
            gap: 1rem;
        }

        .login-field {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-height: 3.4rem;
            padding: 0.4rem 0.95rem;
            border: 1px solid rgba(27, 34, 48, 0.12);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.82);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.55);
            transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }

        .login-field:focus-within {
            border-color: rgba(10, 63, 134, 0.4);
            box-shadow: 0 0 0 0.25rem rgba(10, 63, 134, 0.1);
            transform: translateY(-1px);
        }

        .login-field-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.2rem;
            height: 2.2rem;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(10, 63, 134, 0.14), rgba(109, 11, 18, 0.1));
            color: var(--op-blue);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .login-input {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--op-ink);
            font-size: 1rem;
            font-weight: 600;
            padding: 0;
            box-shadow: none !important;
        }

        .login-input::placeholder {
            color: #6d7786;
            font-weight: 500;
        }

        .btn-login {
            min-height: 3rem;
            border: 0;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--op-red), var(--op-blue));
            color: #fff;
            font-weight: 800;
            letter-spacing: 0.04em;
            box-shadow: 0 16px 32px rgba(36, 41, 82, 0.2);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }

        .btn-login:hover {
            color: #fff;
            filter: brightness(1.04);
            transform: translateY(-1px);
            box-shadow: 0 20px 40px rgba(36, 41, 82, 0.24);
        }

        .btn-login:focus {
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(10, 63, 134, 0.16), 0 18px 36px rgba(36, 41, 82, 0.22);
        }

        .alert-danger {
            border: 0;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(109, 11, 18, 0.1), rgba(231, 76, 60, 0.16));
            color: #7b1118;
            font-weight: 700;
            box-shadow: inset 0 0 0 1px rgba(109, 11, 18, 0.08);
        }

        .login-note {
            margin-top: 1.5rem;
            color: #5c6472;
            font-size: 0.95rem;
        }

        @media (max-width: 991px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-brand {
                align-items: center;
                padding: 2rem 1.5rem 0;
            }

            .login-panel {
                padding-top: 1.5rem;
            }
        }
    </style>
</head>
<body class="login-page">
    <div class="login-shell">
        <section class="login-brand">
            <div class="brand-panel">
                <img class="brand-mark" src="images/op-logo-small.png" alt="Onward Philippines logo" loading="eager" decoding="async" width="110" height="110">
                <p class="login-kicker"><i class="bi bi-shield-lock"></i> Secure Access</p>
                <h1 class="brand-title">ONWARDS PHILIPPINES</h1>
                <p class="brand-subtitle">Bayanihan Damayan People's National Movement admin portal for memberships, collections, reports, and day-to-day account operations.</p>
            </div>
        </section>

        <section class="login-panel">
            <div class="card login-card">
                <div class="card-body login-card-body">
                    <p class="login-kicker"><i class="bi bi-person-badge"></i> Admin Portal</p>
                    <h2 class="login-title">Sign in</h2>
                    <p class="login-copy">Use your assigned username and password to access the dashboard.</p>

                    <?php if ($errorMessage !== '') { ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($errorMessage); ?>
                        </div>
                    <?php } ?>

                    <form action="login.php" method="post" novalidate class="login-form">
                        <div class="login-field">
                            <span class="login-field-icon"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="username" class="login-input" placeholder="Username" autocomplete="username" required>
                        </div>
                        <div class="login-field">
                            <span class="login-field-icon"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password" class="login-input" placeholder="Password" autocomplete="current-password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-login">Sign In</button>
                        </div>
                    </form>

                    <p class="login-note">Need access help? Contact the system administrator.</p>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
