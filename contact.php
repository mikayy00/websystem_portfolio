<?php
$pageTitle = 'Contact Me | ' . $name;
$currentPage = 'contact';
require __DIR__ . '/includes/header.php';
?>

    <section class="contact-hero">
        <div class="container">
            <h1>Get In Touch</h1>
            <p>I'd be happy to connect with you! If you'd like to ask me something, share feedback, or just say hello, feel free to reach out.</p>
        </div>
    </section>

    <section class="contact">
        <div class="container">
            <div class="content-card">
                <div class="contact-content">
                <div class="contact-info">
                    <h2>My Details</h2>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h3>Email</h3>
                            <p><?php echo htmlspecialchars($emailPersonal); ?></p>
                            <small>this is my personal email</small>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <div>
                            <h3>CSPC Email</h3>
                            <p><?php echo htmlspecialchars($emailSchool); ?></p>
                             <small>This is my school email</small>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h3>Location</h3>
                            <p><?php echo htmlspecialchars($location); ?></p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h3>Academic Status</h3>
                            <p><?php echo htmlspecialchars($course); ?></p>
                            <small>Studying at Camarines Sur Polytechnic Colleges</small>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form">
                    <h2>Send Me a Message</h2>
                    <form id="contactForm" action="send_message.php" method="POST">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Your Email</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" class="form-control" rows="5" required placeholder="Type your question or message here..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>


