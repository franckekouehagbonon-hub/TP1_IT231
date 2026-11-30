<?php
/**
 * ============================================================================
 *  includes/footer.php — PIED DE PAGE COMMUN À TOUTES LES PAGES
 * ============================================================================
 *
 * Ce fichier termine le document HTML commencé dans includes/header.php :
 * il ferme </main>, affiche le pied de page, puis ferme </body> et </html>.
 * Il est inclus à la toute fin de chaque page.
 */
?>
    </main>
    <footer class="pied">
        <?php /* date('Y') renvoie l'année en cours sur 4 chiffres (ex. 2026) :
                 le copyright se met à jour automatiquement chaque année.
                 &copy; est l'entité HTML du symbole ©. */ ?>
        <p>&copy; <?= date('Y') ?> Médiathèque IPNET – Projet IT 231, Développement Web I</p>
    </footer>
</body>
</html>
