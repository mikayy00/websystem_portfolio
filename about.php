<?php
$pageTitle = 'About Me | ' . $name;
$currentPage = 'about';
require __DIR__ . '/includes/header.php';
?>
    <section class="about-hero">
        <div class="container">
            <h1>About Me</h1>
            <p>Get to know more about my journey as a <?php echo htmlspecialchars($course); ?></p>
        </div>
    </section>

    <section class="about">
        <div class="container">
            <style>
                .about-main {
                    background: linear-gradient(to bottom, #B9B28A, #fdf3ec 100%);
                    border-radius: 20px;
                    padding: 28px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                }

                .about-header { 
                    display: flex; 
                    align-items: center; 
                    justify-content: flex-start; 
                    gap: 40px; 
                    flex-wrap: nowrap; 
                    margin-bottom: 20px;
                    padding-top: 20px;
                }

                .about-header > div:last-child {
                    flex: 1;
                    max-width: 600px;
                }

                .about-header h2 {
                    font-size: 1.8rem;
                    font-weight: 700;
                    color: #2b2b2b;
                    margin-bottom: 8px;
                    position: relative;     
                    display: inline-block;  
                }
                .about-header p {
                    font-size: 1rem;
                    line-height: 1.6;
                    color: #2b2b2b;
                    margin-top: 20px !important;
                }
                .about-photo-ring { 
                    width: 220px; 
                    height: 220px; 
                    border-radius: 50%; 
                    padding: 12px; 
                    background: #fffaf7; 
                    border: 10px solid #7A5230;
                    box-shadow: 0 14px 36px rgba(0,0,0,0.12); 
                    border: 8px solid var(--primary); 
                    display: flex; 
                    align-items: center; 
                    justify-content: center; 
                }
                .about-photo {
                    width: 100%;
                    height: 100%; 
                    object-fit: cover; 
                    border-radius: 50%; 
                }
                .about-columns { 
                    display: grid; 
                    grid-template-columns: 
                    repeat(2, 1fr); 
                    gap: 22px; 
                    margin-top: 28px; 
                }
                .about-card { 
                    background: #f6ece5; 
                    border-radius: 16px; 
                    padding: 24px; 
                    box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
                }
                .about-actions { 
                    text-align: center; 
                    margin-top: 26px; 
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
                    transition: background .2s ease, color .2s ease; }
                .btn-accent-outline:hover {
                    background: #d4a373;
                    color: #fff; }
                .badge { 
                    display: inline-block; 
                    padding: 8px 14px; 
                    background: #fffaf7; 
                    color: #2b2b2b; 
                    border-radius: 999px; 
                    margin: 4px 6px 0 0; 
                    border: 1px solid rgba(0,0,0,0.05); }
                    @media (max-width: 768px) { .about-header {
                        flex-direction: column;
                        align-items: center;
                        text-align: center;
                    }
                    .about-photo-ring {
                        margin-bottom: 16px;
                    }

                    .about-columns {
                        grid-template-columns: 1fr;
                    }

                    .about-header h2, 
                    .about-header p {
                        text-align: center;
                    }
                }

            </style>

            <div class="about-main">
                <div class="about-header">
                    <div class="about-photo-ring">
                        <img src="ella.jpg" alt="<?php echo htmlspecialchars($name); ?>" class="about-photo">
                    </div>
                    <div>
                        <h2 style="margin-bottom: 8px; color: #2b2b2b;">About <?php echo htmlspecialchars($name); ?></h2>
                        <p style="margin: 0; color: #2b2b2b;">An IT student with a passion for learning and exploring the different fields of technology.
                                                                while coding isn't my strongest interest, I enjoy discovering new concepts, tools, and approaches that challenge me to grow.</p>
                        <p>I focus on developing my skills step by step, staying adaptive, and applying what I learn to real-world situations.
                            My aim is to build a future in IT where I can keep learning, contribute meaningfully, and make a positive difference through technology.
                        </p>
                    </div>
                </div>

                <div class="about-columns">
                    <div>
                        <div class="about-card">
                            <h3 style="margin-bottom: 10px; color: #2b2b2b;">My Academic Journey</h3>
                            <p style="color: #2b2b2b;">I am currently pursuing a Bachelor's degree in Information Technology, where I explore various fields such as networking, databases, 
                                and system management, while continously learning and adapting to new challenges.</p>
                        </div>
                        <div class="about-card" style="margin-top: 20px;">
                            <h3 style="margin-bottom: 10px; color: #2b2b2b;">My Interests</h3>
                            <ul style="padding-left: 18px; color: #2b2b2b;">
                                <li>Exploring new technologies</li>
                                <li>Learning IT tools and skills</li>
                                <li>Helping classmates</li>
                                <li>Designing interfaces</li>
                                <li>Reading about new tech trends</li>
                            </ul>
                        </div>
                    </div>

                    <div>
                        <div class="about-card">
                            <h3 style="margin-bottom: 10px; color: #2b2b2b;">My Skills &amp; Technologies</h3>
                            <div>
                                <span class="badge">Teamwork &amp; Collaboration</span>
                                <span class="badge">Adaptability</span>
                                <span class="badge">Communication</span>
                                <span class="badge">Critical Thinking</span>
                                <span class="badge">Willingness to Learn</span>
                            </div>
                        </div>
                        <div class="about-card" style="margin-top: 20px;">
                            <h3 style="margin-bottom: 10px; color: #2b2b2b;">Goals &amp; Aspirations</h3>
                            <p style="color: #2b2b2b;">My goal is to become a skilled IT professional who can create simple and useful systems for people. 
                                                        I want to develop projects that make learning and daily tasks easier.
                                                        I also aim to keep improving my skills and help others through technology.</p>
                        </div>
                    </div>
                </div>

                <div class="about-actions">
                    <a href="projects.php" class="btn-accent" style="margin-right: 12px;">View My Projects</a>
                    <a href="contact.php" class="btn-accent-outline">Get In Touch</a>
                </div>
            </div>
        </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>


