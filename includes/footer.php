    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-5 pb-5">
                <div class="col-lg-5">
                    <a class="brand-mark brand-mark--footer" href="index.php">
                        <span class="brand-mark__symbol">L</span>
                        <span><?= APP_NAME ?></span>
                    </a>
                    <p class="footer-intro mt-4 mb-0">A considered catalog of frames with a point of view. Built for everyday light, wherever it finds you.</p>
                </div>
                <div class="col-6 col-lg-2 offset-lg-2">
                    <p class="footer-label">Explore</p>
                    <ul class="footer-links list-unstyled mb-0">
                        <li><a href="catalog.php">Shop all</a></li>
                        <li><a href="catalog.php?category=Sunglasses">Sunglasses</a></li>
                        <li><a href="catalog.php?category=Optical">Optical</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <p class="footer-label">Visit</p>
                    <ul class="footer-links list-unstyled mb-0">
                        <li><a href="mailto:hello@lensroom.test">Email us</a></li>
                        <li><a href="admin/">Admin workspace</a></li>
                        <li><a href="README.md">Project notes</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
                <span>© <?= date('Y') ?> LENSROOM. Demo catalog template.</span>
                <span>Made for clear horizons.</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
