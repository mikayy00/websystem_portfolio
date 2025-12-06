<?php
$pageTitle = 'Mikailla Nicole | Student Portfolio';
$currentPage = 'home';
require __DIR__ . '/includes/header.php';
?>

    <section id="home">
        <div class="container">
            <style>
                .home-main { 
                    background: linear-gradient(to bottom, #B9B28A 0%, #fdf3ec 100%); 
                    border-radius: 20px; 
                    padding: 25px; 
                    margin-top: 30px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
                }
                .home-header { 
                    display: flex; 
                    align-items: center; 
                    gap: 48px; 
                    flex-wrap: wrap; 
                }
                .home-photo-ring { 
                    width: 240px; 
                    height: 240px; 
                    border-radius: 50%; 
                    padding: 10px; 
                    background: #fffaf7; 
                    border: 10px solid #7A5230; 
                    box-shadow: 0 14px 36px rgba(0,0,0,0.12); 
                    display: flex; 
                    align-items: center; 
                    justify-content: center; 
                    flex-shrink: 0;
                    overflow: hidden; 
                }
                .home-photo { 
                    width: 100%; 
                    height: 100%; 
                    object-fit: cover; 
                    object-position: center; 
                    border-radius: 50%; 
                    display: block; 
                }
                .home-intro { 
                    flex: 1 1 360px; 
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                }
                .home-intro h1 { 
                    color: #3b2a1a; 
                    margin-bottom: 10px; 
                }
                .home-intro p { 
                    color: #4f4f4f; 
                    margin: 0 0 16px 0; 
                }
                .home-actions { 
                    margin-top: 12px; 
                }
                .btn-accent { 
                    background: #d4a373; 
                    color: #fff; 
                    border-radius: 10px; 
                    padding: 12px 28px; 
                    display: inline-block; 
                    text-decoration: none; 
                    transition: transform .2s ease, box-shadow .3s ease; 
                }
                .btn-accent:hover { 
                    transform: translateY(-2px); 
                    box-shadow: 0 10px 20px rgba(212,163,115,.3); 
                }
                .btn-accent-outline { 
                    background: transparent; 
                    border: 2px solid #d4a373; 
                    color: #d4a373; 
                    border-radius: 10px; 
                    padding: 12px 28px; 
                    display: inline-block; 
                    text-decoration: none; 
                    transition: background .2s ease, color .2s ease; 
                }
                .btn-accent-outline:hover { 
                    background: #d4a373; 
                    color: #fff; 
                }
                .home-columns { 
                    display: grid; 
                    grid-template-columns: repeat(2, 1fr); 
                    gap: 22px; 
                    margin-top: 30px; 
                }
                .home-card { 
                    background: #f6ece5; 
                    border-radius: 16px; 
                    padding: 20px; 
                    box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
                }
                .home-card h3 { 
                    color: #3b2a1a; 
                    margin-bottom: 12px; 
                }
                .home-card p, .home-card li { 
                    color: #4f4f4f; 
                }
                .home-bottom { 
                    text-align: center; 
                    margin-top: 28px; 
                }
                @media (max-width: 768px) { .home-columns { grid-template-columns: 1fr; } 
                .home-header { justify-content: center; 
                    text-align: center; } 
                .home-intro h1 { 
                    text-align: center; } 
                }
            </style>

            <div class="home-main">
                <div class="home-header">
                    <div class="home-photo-ring">
                        <img src="ella.jpg" alt="<?php echo htmlspecialchars($name); ?>" class="home-photo">
                    </div>
                    <div class="home-intro">
                        <h1>Hi, I'm <?php echo htmlspecialchars($name); ?>!</h1>
                        <p>I'm an <?php echo htmlspecialchars($course); ?> with a passion for learning and exploring different areas of technology. Welcome to my portfolio!</p>
                        <div class="home-actions">
                            <a href="projects.php" class="btn-accent" style="margin-right: 10px;">View My Work</a>
                            <a href="contact.php" class="btn-accent-outline" style="margin-right: 10px;">Get In Touch</a>
                            <a href="edit.php" class="btn-accent">Edit Info</a>
                        </div>
                    </div>
                </div>
                <div class="home-columns">
                    <div>
                        <div class="home-card">
                            <h3>About Me</h3>
                            <p>Hello! I'm an IT student who enjoys discovering new tools, concepts, and emerging technologies that help me grow. While coding isn't my strongest interest, I'm curious about networking, databases, system management, and technology trends.</p>
                        </div>
                        
                    </div>
                    <div>
                        <div class="home-card">
                            <h3>My Skills</h3>
                            <div class="skills">
                                <?php foreach ($skills as $skill): ?>
                                    <span class="skill"><?php echo htmlspecialchars($skill); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="home-card" style="margin-top: 20px;">
                            <h3>Quick Links</h3>
                            <p>Learn more about me and explore my projects.</p>
                            <a href="about.php" class="btn-accent" style="margin-right: 10px;">About Me</a>
                            <a href="projects.php" class="btn-accent-outline">Projects</a>
                        </div>
                    </div>
                </div>

                <div class="home-bottom">
                    <a href="about.php" class="btn-accent" style="margin-right: 10px;">Learn More</a>
                    <a href="contact.php" class="btn-accent-outline">Contact Me</a>
                </div>
            </div>
        </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>


