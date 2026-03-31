<?php
require_once __DIR__ . '/bootstrap.php';
$headerUser = Auth::currentUser();
$logoutToken = Auth::logoutToken();
?>
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a href="./index.php" class="nav-link">Dashboard</a>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto align-items-center gap-2">
            <li class="nav-item">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                    <i class="bi bi-printer"></i>
                    <span class="d-none d-md-inline">Print Page</span>
                </button>
            </li>
            <li class="nav-item d-none d-md-block">
                <span class="nav-link">User Level: <strong><?php echo htmlspecialchars((string) ($headerUser['userLevel'] ?? '')); ?></strong></span>
            </li>
            <li class="nav-item d-none d-md-block">
                <span class="nav-link">Position: <strong><?php echo htmlspecialchars((string) ($headerUser['position'] ?? '')); ?></strong></span>
            </li>
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <span class="d-none d-md-inline"><?php echo htmlspecialchars((string) ($headerUser['fullName'] ?? '')); ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-primary">
                        <p>
                            <?php echo htmlspecialchars((string) ($headerUser['fullName'] ?? '')); ?>
                            <small><?php echo htmlspecialchars((string) ($headerUser['dateRegistered'] ?? '')); ?></small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <form method="post" action="logout.php" class="d-inline-block float-end">
                            <input type="hidden" name="logout_token" value="<?php echo htmlspecialchars($logoutToken); ?>">
                            <button type="submit" class="btn btn-default btn-flat">Sign out</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
