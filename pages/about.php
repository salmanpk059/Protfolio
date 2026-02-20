<?php
$page_title = 'About';
$root = '../';
include '../includes/header.php';
?>
<main>
    <?php include '../includes/nav.php'; ?>

    <div class="container">
        <section class="about-page">
            <!-- Top Section - Photo & Journey -->
            <div class="about-hero">
                <div class="about-photo-section">
                    <div class="photo-placeholder">
                        <img src="../assets/profile.jpeg" alt="Muhammad Salman" class="about-profile-img">
                    </div>
                </div>

                <div class="about-journey">
                    <span class="journey-badge">MY JOURNEY</span>
                    <h1 class="about-hero-title">I'm Muhammad Salman</h1>
                    <h2 class="about-subtitle">Developer & Designer</h2>

                    <p class="about-description">
                        Bridging the gap between complex code and beautiful design. Combining CS fundamentals with HR
                        leadership.
                    </p>

                    <div class="about-stats">
                        <div class="stat-item">
                            <h3>2+</h3>
                            <p>Years Exp.</p>
                        </div>
                        <div class="stat-item">
                            <h3>15+</h3>
                            <p>Projects</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Technical Arsenal Section -->
            <div class="technical-arsenal">
                <h2 class="arsenal-title">Technical Arsenal</h2>

                <div class="arsenal-grid">
                    <div class="arsenal-card">
                        <div class="arsenal-icon code-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 8L4 12L8 16M16 8L20 12L16 16M12 4L8 20" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                        <h3>Front-end Dev</h3>
                        <ul>
                            <li>React, HTML, CSS, Java GUI</li>
                        </ul>
                    </div>

                    <div class="arsenal-card">
                        <div class="arsenal-icon design-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="2" />
                                <circle cx="12" cy="12" r="3" fill="currentColor" />
                            </svg>
                        </div>
                        <h3>Figma Designer</h3>
                        <ul>
                            <li>High-Fidelity UI & Systems</li>
                        </ul>
                    </div>

                    <div class="arsenal-card">
                        <div class="arsenal-icon hr-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="7" r="3" stroke="currentColor" stroke-width="2" />
                                <path d="M5 20C5 16.134 8.134 13 12 13C15.866 13 19 16.134 19 20" stroke="currentColor"
                                    stroke-width="2" />
                            </svg>
                        </div>
                        <h3>HR & Mgmt</h3>
                        <ul>
                            <li>Team Synergy & Coordination</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Education Section -->
            <div class="education-section">
                <h2 class="education-title">Education</h2>

                <div class="education-grid">
                    <div class="education-card primary">
                        <div class="edu-year">2022 - PRESENT</div>
                        <h3>BS Computer Science</h3>
                        <p>COMSATS University</p>
                    </div>

                    <div class="education-card secondary">
                        <div class="edu-year">2020 - 2022</div>
                        <h3>FSc Pre-Engineering</h3>
                        <p>Govt College</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include '../includes/footer.php'; ?>