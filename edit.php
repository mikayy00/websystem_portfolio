<?php
$pageTitle = 'Edit Profile | PORTFOLIO_WEBSYS';
$currentPage = '';
require __DIR__ . '/includes/header.php';
?>

<?php

$name = "Mikailla Nicole Praxides";
$email = "mikaipraxides@gmail.com";
$bio = "Hi! I'm Mikaila Nicole Praxides, learning how to build clean and simple websites one step at a time.";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = isset($_POST['name']) ? $_POST['name'] : $name;
  $email = isset($_POST['email']) ? $_POST['email'] : $email;
  $bio = isset($_POST['bio']) ? $_POST['bio'] : $bio;
}

function e($value) {
  return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

    <section class="about-preview">
        <div class="container">
            <div class="content-card">
                <h2>Edit Profile</h2>
                <p class="muted" style="text-align:center; margin-bottom: 20px;">You can update your details below. Once you click “Save Changes,” the page will refresh and show your new information.</p>

                <div style="text-align:center; margin-bottom:20px;">
                    <a href="home.php" class="btn btn-outline">&larr; Back to Home</a>
                </div>

                <form method="post" action="">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?php echo e($name); ?>" placeholder="Enter your name" />
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo e($email); ?>" placeholder="Enter your email" />
                    </div>

                    <div class="form-group">
                        <label for="bio">Short Bio</label>
                        <textarea id="bio" name="bio" class="form-control" placeholder="Write a short bio..."><?php echo e($bio); ?></textarea>
                    </div>

                    <div style="margin-top: 10px;">
                        <button type="submit" class="btn">Save Changes</button>
                    </div>
                </form>
            </div>

            <div class="content-card" style="margin-top: 30px;">
                <h2>Preview</h2>
                <p><strong>Name:</strong> <?php echo e($name); ?></p>
                <p><strong>Email:</strong> <?php echo e($email); ?></p>
                <div>
                    <strong>Bio:</strong>
                    <p><?php echo nl2br(e($bio)); ?></p>
                </div>
            </div>
        </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>

