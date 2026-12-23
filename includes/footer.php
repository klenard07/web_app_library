    <footer class="site-footer">
        <p>&copy; <?php echo date("Y"); ?> Βιβλιοθήκη &bull; Οδός Αμερικής, Ρόδος &bull; Τηλ. 22410 00000</p>
    </footer>

    <?php if (!empty($showDashboardNav) && !empty($roleNavItems)): ?>
        <nav class="bottom-nav" aria-label="Πλοήγηση Πίνακα Ελέγχου">
            <?php foreach ($roleNavItems as $item): ?>
                <?php $activeClass = (basename($item["path"]) === $currentPage) ? " active" : ""; ?>
                <a class="bottom-nav-link<?php echo $activeClass; ?>" href="<?php echo $basePath . $item["path"]; ?>">
                    <i class="bi <?php echo $item["icon"]; ?>" aria-hidden="true"></i>
                    <span><?php echo $item["label"]; ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>

    <script src="<?php echo $basePath; ?>js/menu.js"></script>
</body>
</html>
