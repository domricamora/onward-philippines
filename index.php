<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (isset($_SESSION['username'])) {
    header('Location: system/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Onward Philippines</title>
    <link rel="icon" type="image/x-icon" href="images/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Onward Philippines">
    <meta name="author" content="We.Connect">
    <meta name="description" content="Onward Philippines admin portal.">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous">
    <style>
        :root {
            --op-red: #6d0b12;
            --op-red-dark: #3d0409;
            --op-blue: #0a3f86;
            --op-cream: rgba(255, 251, 244, 0.94);
            --op-ink: #1b2230;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: "Source Sans 3", sans-serif;
            color: var(--op-ink);
            background:
                linear-gradient(135deg, rgba(10, 63, 134, 0.92), rgba(61, 4, 9, 0.92)),
                url("images/bg.png") center/cover no-repeat fixed;
        }

        .landing-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 2rem;
        }

        .landing-card {
            width: min(1120px, 100%);
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(320px, 420px);
            overflow: hidden;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 30px 80px rgba(8, 17, 36, 0.28);
            backdrop-filter: blur(10px);
        }

        .landing-copy {
            padding: 3rem;
            color: #fff;
        }

        .landing-mark {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin-bottom: 1.25rem;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.12);
            padding: 1rem;
        }

        .landing-kicker {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            font-size: 0.86rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .landing-title {
            margin: 1rem 0 0.75rem;
            font-size: clamp(2.4rem, 5vw, 4.5rem);
            line-height: 0.92;
            font-weight: 900;
            letter-spacing: 0.04em;
        }

        .landing-subtitle {
            margin: 0;
            max-width: 36rem;
            font-size: 1.08rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.84);
        }

        .landing-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: var(--op-cream);
        }

        .cta-card {
            width: 100%;
            padding: 2rem;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.68);
            box-shadow: inset 0 0 0 1px rgba(27, 34, 48, 0.06);
        }

        .cta-title {
            margin: 0 0 0.5rem;
            font-size: 2rem;
            font-weight: 800;
            color: var(--op-red-dark);
        }

        .cta-copy {
            margin: 0 0 1.5rem;
            color: #5c6472;
            line-height: 1.6;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 3.25rem;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--op-red), var(--op-blue));
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .cta-button:hover {
            filter: brightness(1.05);
        }

        .cta-meta {
            margin-top: 1rem;
            font-size: 0.95rem;
            color: #5c6472;
        }

        @media (max-width: 991px) {
            .landing-card {
                grid-template-columns: 1fr;
            }

            .landing-copy,
            .landing-panel {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <main class="landing-shell">
        <section class="landing-card">
            <div class="landing-copy">
                <img class="landing-mark" src="images/op-logo-small.png" alt="Onward Philippines logo" loading="eager" decoding="async" width="120" height="120">
                <span class="landing-kicker">Onward Philippines</span>
                <h1 class="landing-title">Bayanihan Damayan People's National Movement</h1>
                <p class="landing-subtitle">
                    Centralized access for memberships, collections, reports, and internal operations.
                    Use the admin portal to manage daily workflows with a consistent, lightweight interface.
                </p>
            </div>
            <div class="landing-panel">
                <div class="cta-card">
                    <h2 class="cta-title">Enter the portal</h2>
                    <p class="cta-copy">
                        Continue to the secure login page to access the dashboard, reports, payment schedules, and member records.
                    </p>
                    <a class="cta-button" href="login.php">Open Login</a>
                    <p class="cta-meta">Authorized users only.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
