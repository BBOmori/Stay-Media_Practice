<?php
session_start();
if (!isset($_SESSION['data']) || !is_array($_SESSION['data'])) {
    header('Location: ../');
    exit;
}
$data = $_SESSION['data'];
$name = htmlspecialchars($data['intern_name'], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8');
$department = htmlspecialchars($data['department'], ENT_QUOTES, 'UTF-8');
$experienceLevel = htmlspecialchars(ucfirst($data['experience_level']), ENT_QUOTES, 'UTF-8');
$photoFilename = isset($data['photo']) ? basename($data['photo']) : '';
$photoPath = __DIR__ . '/../uploads/' . $photoFilename;
$hasProfilePhoto = $photoFilename !== '' && is_file($photoPath);
$initial = htmlspecialchars(strtoupper(substr((string) $data['intern_name'], 0, 1)), ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My profile | Stay Media Interns</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="../assets/css/site.css" rel="stylesheet">
</head>
<body class="profile-page">
    <nav class="navbar bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand brand-mark" href="../">STAY MEDIA</a>
            <a class="btn btn-outline-secondary" href="./logout.php">Sign out</a>
        </div>
    </nav>
    <main class="container py-5">
        <header class="text-center mb-5">
            <span class="eyebrow">INTERN PORTAL</span>
            <h1 class="display-6 fw-bold mt-2">Your profile</h1>
            <p class="text-secondary mb-0">A quick overview of your internship details.</p>
        </header>
        <section class="profile-card card border-0 shadow-lg mx-auto overflow-hidden" aria-label="Your intern profile">
            <div class="profile-card-accent"></div>
            <div class="card-body p-4 p-md-5">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-4">
                    <?php if ($hasProfilePhoto): ?>
                        <img class="profile-avatar" src="../uploads/<?php echo rawurlencode($photoFilename); ?>" alt="<?php echo $name; ?> profile photo">
                    <?php else: ?>
                        <div class="profile-avatar" aria-hidden="true"><?php echo $initial; ?></div>
                    <?php endif; ?>
                    <div>
                        <span class="badge rounded-pill badge-level"><?php echo $experienceLevel; ?></span>
                        <h2 class="h3 fw-bold mt-2 mb-0"><?php echo $name; ?></h2>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="profile-detail">
                            <span class="detail-label">Name</span>
                            <p class="detail-value mb-0"><?php echo $name; ?></p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="profile-detail">
                            <span class="detail-label">Email</span>
                            <p class="detail-value mb-0"><?php echo $email; ?></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="profile-detail">
                            <span class="detail-label">Department</span>
                            <p class="detail-value mb-0"><?php echo $department; ?></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="profile-detail">
                            <span class="detail-label">Experience level</span>
                            <p class="detail-value mb-0"><?php echo $experienceLevel; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>