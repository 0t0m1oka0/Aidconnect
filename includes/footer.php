</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3>AidConnect</h3>
            <p>Platformă pentru oportunități IT: internshipuri, granturi tehnologice, voluntariat digital, proiecte software, traininguri și colaborări profesionale.</p>
        </div>
        <div>
            <h4>Platformă</h4>
            <a href="opportunities.php">Oportunități</a>
            <a href="organizations.php">Organizații</a>
            <a href="guide.php">Ghid aplicare</a>
            <a href="terms.php">Termeni și condiții</a>
        </div>
        <div>
            <h4>Utilizator</h4>
            <?php if(is_logged()): ?>
                <a href="dashboard.php">Contul meu</a>
                <a href="favorites.php">Salvări</a>
                <a href="logout.php">Ieșire</a>
            <?php else: ?>
                <a href="login.php">Autentificare</a>
                <a href="register.php">Înregistrare</a>
            <?php endif; ?>
        </div>
        <div>
            <h4>Administrare</h4>
            <a href="admin/index.php">Admin Panel</a>
            <a href="contact.php">Contact</a>
        </div>
    </div>
    <div class="footer-bottom">
        AidConnect — Opportunities. Resources. Impact.
    </div>
</footer>
<script src="assets/js/app.js"></script>
</body>
</html>
