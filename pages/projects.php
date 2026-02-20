<?php 
$page_title = 'Projects';
$root = '../';
include '../includes/header.php';
?>
<main>
    <?php 
    $nav_path = '../includes/nav.php';
    include $nav_path;
    ?>
    
    <div class="container">
        <section class="projects-section">
            <div class="portfolio-badge">PORTFOLIO</div>
            <h1 class="section-title">Selected Works</h1>
            <p class="section-subtitle">A curation of my technical builds and creative designs.</p>

            <div class="projects-controls">
                <div>
                    <button class="filter-btn active" data-filter="all">All</button>
                    <button class="filter-btn" data-filter="design">UI Design</button>
                    <button class="filter-btn" data-filter="development">Development</button>
                </div>
            </div>

            <div class="projects-grid">
                <div class="project-card" data-category="development" data-status="live">
                    <div class="project-image"></div>
                    <div class="project-content">
                        <h3 class="project-title">Trackify AI</h3>
                        <p class="project-desc">AI-Powered Lost & Found App</p>
                        <div class="project-tags">
                            <span class="tag">Python</span>
                            <span class="tag">AI/ML</span>
                            <span class="tag">React Native</span>
                            <span class="tag">Firebase</span>
                        </div>
                        <a href="#" class="project-arrow">→</a>
                    </div>
                </div>

                <div class="project-card" data-category="design" data-status="live">
                    <div class="project-image"></div>
                    <div class="project-content">
                        <h3 class="project-title">Trackify App</h3>
                        <p class="project-desc">Financial Management for Students</p>
                        <div class="project-tags">
                            <span class="tag">Figma</span>
                            <span class="tag">UI/UX</span>
                        </div>
                        <a href="#" class="project-arrow">→</a>
                    </div>
                </div>

                <div class="project-card" data-category="development" data-status="live">
                    <div class="project-image"></div>
                    <div class="project-content">
                        <h3 class="project-title">Train Reservation</h3>
                        <p class="project-desc">Java-based Booking System</p>
                        <div class="project-tags">
                            <span class="tag">Java</span>
                            <span class="tag">Backend</span>
                        </div>
                        <a href="#" class="project-arrow">→</a>
                    </div>
                </div>

                <div class="project-card" data-category="development" data-status="live">
                    <div class="project-image"></div>
                    <div class="project-content">
                        <h3 class="project-title">Crypto Lab Tool</h3>
                        <p class="project-desc">Secure Messaging CLI</p>
                        <div class="project-tags">
                            <span class="tag">Python</span>
                            <span class="tag">Security</span>
                        </div>
                        <a href="#" class="project-arrow">→</a>
                    </div>
                </div>

                <div class="project-card" data-category="design" data-status="live">
                    <div class="project-image"></div>
                    <div class="project-content">
                        <h3 class="project-title">Giftyify</h3>
                        <p class="project-desc">Business Pitch Deck</p>
                        <div class="project-tags">
                            <span class="tag">Branding</span>
                        </div>
                        <a href="#" class="project-arrow">→</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
