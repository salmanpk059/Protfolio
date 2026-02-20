<?php
$page_title = 'Home';
$root = './';
include './includes/header.php';
?>

<main>
    <?php include './includes/nav.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>

        <div class="container hero-content">
            <div class="hero-text">
                <div class="hero-badge">
                    <div class="dot"></div>
                    Available for Work
                </div>

                <h1 class="hero-title">
                    Building the <br>
                    <span class="gradient-text">Digital Future</span>
                </h1>

                <p class="hero-desc">
                    I craft high-performance websites and applications with a focus on modern aesthetics and seamless
                    user experiences. Bridging the gap between
                    <strong style="color: var(--text-primary)">Design</strong> and <strong
                        style="color: var(--text-primary)">Development</strong>.
                </p>

                <div class="hero-buttons">
                    <a href="pages/projects.php" class="btn btn-primary">View My Work</a>
                    <a href="pages/contact.php" class="btn btn-secondary">Contact Me</a>
                </div>
            </div>

            <!-- MS Orbit Visual -->
            <div class="hero-visual">
                <div class="orbit-container">
                    <div class="center-circle">
                        <div class="center-text">MS</div>
                    </div>
                    <div class="orbiting-cards">
                        <!-- Card 1: Figma -->
                        <div class="orbit-card card-figma">
                            <div class="card-icon">🎨</div>
                            <div class="card-content">
                                <span class="card-title">Figma Dev</span>
                                <span class="card-subtitle">High-Fidelity UI</span>
                            </div>
                        </div>
                        <!-- Card 2: Front-End -->
                        <div class="orbit-card card-frontend">
                            <div class="card-icon">⚛️</div>
                            <div class="card-content">
                                <span class="card-title">Front-End</span>
                                <span class="card-subtitle">Web & App</span>
                            </div>
                        </div>
                        <!-- Card 3: HR Basics -->
                        <div class="orbit-card card-hr">
                            <div class="card-icon">👤</div>
                            <div class="card-content">
                                <span class="card-title">HR Basics</span>
                                <span class="card-subtitle">Team Synergy</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="skills-section">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">My Arsenal</span>
                <h2 class="section-title">Technologies & Tools</h2>
            </div>

            <div class="skills-grid">
                <div class="skill-box">
                    <div class="skill-icon">☕</div>
                    <div class="skill-name">Java</div>
                </div>
                <div class="skill-box">
                    <div class="skill-icon">🐍</div>
                    <div class="skill-name">Python</div>
                </div>
                <div class="skill-box">
                    <div class="skill-icon">⚛️</div>
                    <div class="skill-name">React</div>
                </div>
                <div class="skill-box">
                    <div class="skill-icon">🐘</div>
                    <div class="skill-name">PHP</div>
                </div>
                <div class="skill-box">
                    <div class="skill-icon">🗄️</div>
                    <div class="skill-name">SQL</div>
                </div>
                <div class="skill-box">
                    <div class="skill-icon">🎨</div>
                    <div class="skill-name">Figma</div>
                </div>
                <div class="skill-box">
                    <div class="skill-icon">🔮</div>
                    <div class="skill-name">Tailwind</div>
                </div>
                <div class="skill-box">
                    <div class="skill-icon">📱</div>
                    <div class="skill-name">Mobile</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Projects -->
    <section class="featured-section">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Selected Works</span>
                <h2 class="section-title">Featured Projects</h2>
            </div>

            <div class="project-grid">
                <!-- Project 1 -->
                <div class="project-card">
                    <div class="project-thumb">
                        <img src="assets/project1-placeholder.jpg" alt="Trackify AI"
                            onerror="this.src='https://placehold.co/600x400/121c38/FFF?text=Trackify+AI'">
                    </div>
                    <div class="project-details">
                        <div class="project-cat">Development</div>
                        <h3 class="project-name">Trackify AI</h3>
                        <p class="project-info">
                            An AI-powered lost and found application using Image Recognition to match lost items.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Python</span>
                            <span class="tag">AI/ML</span>
                            <span class="tag">Firebase</span>
                        </div>
                        <a href="pages/projects.php" class="project-link">View Details →</a>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="project-card">
                    <div class="project-thumb">
                        <img src="https://placehold.co/600x400/121c38/FFF?text=Trackify+App" alt="Trackify Design">
                    </div>
                    <div class="project-details">
                        <div class="project-cat">UI/UX Design</div>
                        <h3 class="project-name">Trackify App</h3>
                        <p class="project-info">
                            Modern financial management app design with focus on student budgeting.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Figma</span>
                            <span class="tag">Prototyping</span>
                        </div>
                        <a href="pages/projects.php" class="project-link">View Details →</a>
                    </div>
                </div>

                <!-- Project 3 -->
                <div class="project-card">
                    <div class="project-thumb">
                        <img src="https://placehold.co/600x400/121c38/FFF?text=Train+Res" alt="Train Reservation">
                    </div>
                    <div class="project-details">
                        <div class="project-cat">Backend</div>
                        <h3 class="project-name">Train Booking</h3>
                        <p class="project-info">
                            Robust Java-based reservation system with complex scheduling logic.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Java</span>
                            <span class="tag">MySQL</span>
                        </div>
                        <a href="pages/projects.php" class="project-link">View Details →</a>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <a href="pages/projects.php" class="btn btn-secondary">View All Projects</a>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section">
        <div class="container stats-grid">
            <div class="stat-item">
                <span class="stat-number">3+</span>
                <span class="stat-label">Years Coding</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">10+</span>
                <span class="stat-label">Projects Built</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">5+</span>
                <span class="stat-label">Happy Clients</span>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-box">
                <h2 class="cta-title">Have a project in mind?</h2>
                <p
                    style="color: var(--text-secondary); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                    I'm currently available for freelance work and internship opportunities. Let's discuss how I can add
                    value to your team.
                </p>
                <a href="pages/contact.php" class="btn btn-primary">Let's Talk</a>
            </div>
        </div>
    </section>

</main>

<?php include './includes/footer.php'; ?>