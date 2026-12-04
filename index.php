<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | Stay Media Interns</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="./assets/css/site.css" rel="stylesheet">
</head>
<body class="auth-page">
    <main class="container auth-shell py-5">
        <header class="text-center mb-4">
            <span class="brand-mark">STAY MEDIA</span>
            <h1 class="display-6 fw-bold mt-3 mb-2">Grow your career with us</h1>
            <p class="text-secondary mb-0">Sign in to your intern profile.</p>
        </header>
        <section class="auth-card card border-0 shadow-lg mx-auto p-4 p-md-5">
            <h2 class="h4 fw-bold mb-1">Welcome back</h2>
            <p class="text-secondary mb-4">Use your account details to continue.</p>
            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success" role="status">Your account is ready. Sign in to view your profile.</div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form action="./actions/login.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="you@example.com" autocomplete="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                </div>
                <div class="mb-4">
                    <label for="experience_level" class="form-label fw-semibold">Experience level</label>
                    <select class="form-select form-select-lg" id="experience_level" name="experience_level" required>
                        <option value="rookie">Rookie</option>
                        <option value="intermediate">Intermediate</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-brand btn-lg w-100">Sign in</button>
            </form>
            <p class="text-center text-secondary mt-4 mb-0">New to Stay Media? <a class="fw-semibold link-brand" href="./mains/register.php">Click here to create an account</a></p>
        </section>
    </main>
</body>
</html>