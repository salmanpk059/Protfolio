<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-col brand-col">
                <a href="<?php echo $root; ?>index.php" class="footer-logo">MS<span>.</span></a>
                <p class="footer-desc">
                    Crafting digital experiences with precision and passion. Let's build something amazing together.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo $root; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $root; ?>pages/projects.php">Projects</a></li>
                    <li><a href="<?php echo $root; ?>pages/about.php">About</a></li>
                    <li><a href="<?php echo $root; ?>pages/contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="footer-col">
                <h4 class="footer-heading">Services</h4>
                <ul class="footer-links">
                    <li><a href="#">UI/UX Design</a></li>
                    <li><a href="#">Web Development</a></li>
                    <li><a href="#">Mobile Apps</a></li>
                    <li><a href="#">Cloud Solutions</a></li>
                </ul>
            </div>

            <!-- Connect -->
            <div class="footer-col">
                <h4 class="footer-heading">Connect</h4>
                <div class="footer-socials">
                    <a href="#" class="social-link" title="LinkedIn">in</a>
                    <a href="#" class="social-link" title="GitHub">gh</a>
                    <a href="#" class="social-link" title="Twitter">tw</a>
                    <a href="#" class="social-link" title="Instagram">ig</a>
                </div>
                <a href="mailto:salmanpk059@gmail.com" class="footer-email">salmanpk059@gmail.com</a>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="copyright">
                &copy; <?php echo date('Y'); ?> Muhammad Salman. All rights reserved.
            </div>
            <div class="designer">
                Designed & Built by <span>Muhammad Salman</span>
            </div>
        </div>
    </div>
</footer>

<script src="<?php echo (isset($root)) ? $root : './'; ?>js/script.js?v=<?php echo time(); ?>"></script>
</body>

</html>