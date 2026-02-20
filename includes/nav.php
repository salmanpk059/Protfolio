<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
// Don't override $root if it's already set
if (!isset($root)) {
    $root = './';
}
?>
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">MS.</div>

        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <ul class="nav-links" id="navLinks">
            <li><a href="<?php echo $root; ?>index.php"
                    class="nav-link <?php echo ($current_page === 'index') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="<?php echo $root; ?>pages/projects.php"
                    class="nav-link <?php echo ($current_page === 'projects') ? 'active' : ''; ?>">Projects</a></li>
            <li><a href="<?php echo $root; ?>pages/about.php"
                    class="nav-link <?php echo ($current_page === 'about') ? 'active' : ''; ?>">About</a></li>
            <li><a href="<?php echo $root; ?>pages/contact.php"
                    class="nav-link <?php echo ($current_page === 'contact') ? 'active' : ''; ?>">Contact</a></li>
            <li class="mobile-cv"><a href="<?php echo $root; ?>cv.pdf" download class="nav-link">Download CV</a></li>
        </ul>
        <a href="<?php echo $root; ?>cv.pdf" download class="cv-btn">Download CV</a>
    </div>
</nav>