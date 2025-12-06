<?php
require __DIR__ . '/includes/data.php';

$senderName = isset($_POST['name']) ? trim($_POST['name']) : '';
$senderEmail = isset($_POST['email']) ? trim($_POST['email']) : '';
$senderMessage = isset($_POST['message']) ? trim($_POST['message']) : '';

$hasError = empty($senderName) || empty($senderEmail) || empty($senderMessage);

$pageTitle = 'Thank You | ' . $name;
$currentPage = 'contact';
require __DIR__ . '/includes/header.php';
?>

    <section class="contact">
        <div class="container">
            <div class="content-card">
                <?php if ($hasError): ?>
                    <h2>Oops! Something went wrong.</h2>
                    <p>Please go back and complete all fields.</p>
                    <p><a class="btn" href="contact.php">Return to Contact Form</a></p>
                <?php else: ?>
                    <h2>Thank You, <?php echo htmlspecialchars($senderName); ?>!</h2>
                    <p>Your message has been received.</p>
                    <p><strong>Summary:</strong></p>
                    <p>Email: <?php echo htmlspecialchars($senderEmail); ?></p>
                    <p>Message:</p>
                    <p><?php echo nl2br(htmlspecialchars($senderMessage)); ?></p>
                    <p style="margin-top:20px;"><a class="btn" href="home.php">Back to Home</a></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>


