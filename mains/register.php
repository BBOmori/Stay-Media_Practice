<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account | Stay Media Interns</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="../assets/css/site.css" rel="stylesheet">
</head>
<body class="auth-page">
    <main class="container auth-shell py-5">
        <div class="text-center mb-4">
            <span class="brand-mark">STAY MEDIA</span>
            <h1 class="display-6 fw-bold mt-3 mb-2">Start your internship journey</h1>
            <p class="text-secondary">Create your intern account to get started.</p>
        </div>

        <section class="auth-card card border-0 shadow-lg mx-auto p-4 p-md-5">
            <h2 class="h4 fw-bold mb-1">Create your account</h2>
            <p class="text-secondary mb-4">Tell us a little about yourself.</p>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form action="../actions/registration.php" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="intern_name" class="form-label fw-semibold">Name</label>
                        <input type="text" class="form-control" id="intern_name" name="intern_name" placeholder="Your full name" autocomplete="name" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" autocomplete="email" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="phone_number" class="form-label fw-semibold">Phone number</label>
                        <input type="tel" class="form-control" id="phone_number" name="phone_number" placeholder="11-digit phone number" maxlength="11" minlength="11" pattern="[0-9]{11}" autocomplete="tel" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="department" class="form-label fw-semibold">Department</label>
                        <input type="text" class="form-control" id="department" name="department" placeholder="Your department" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="experience_level" class="form-label fw-semibold">Experience level</label>
                        <select class="form-select" id="experience_level" name="experience_level" required>
                            <option value="rookie">Rookie</option>
                            <option value="intermediate">Intermediate</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="At least 6 characters" minlength="6" autocomplete="new-password" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="confirm_password" class="form-label fw-semibold">Confirm password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" minlength="6" autocomplete="new-password" required>
                    </div>
                    <div class="col-12">
                        <label for="photo" class="form-label fw-semibold">Profile photo</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                    </div>
                    <div class="col-12 pt-2">
                        <button class="btn btn-brand btn-lg w-100 fw-semibold" type="submit">Create account</button>
                    </div>
                </div>
            </form>
            <p class="text-center text-secondary mt-4 mb-0">Already registered? <a class="fw-semibold link-brand" href="../">Sign in</a></p>
        </section>
    </main>
</body>
</html>