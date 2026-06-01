<?php session_start(); include('includes/db.php'); ?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="grafovi podataka vezanih za pjesme">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="grafikon.css">
    <title>Grafikon</title>
</head>
<body>

    <header>
        <h1>Grafikoni pjesama</h1>
    </header>

    <nav aria-label="Primarna navigacija">
        <ul class="nav-lista">
            <li><a href="index.php">Početna</a></li>
            <li><a href="grafikon.php">Grafikoni</a></li>
            <li><a href="slike.php">Galerija</a></li>
            <?php if (isset($_SESSION['korisnik_username'])): ?>
                <li><a href="auth.php?odjava=1">Odjava (<?= $_SESSION['korisnik_username'] ?>)</a></li>
            <?php else: ?>
                <li><a href="auth.php">Prijava</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main>
        <section class="graf-blok">
            <h2>Pie chart žanrova</h2>

            <!-- graf se pojavljuje rotacijom akd se stranica otvori -->
            <div class="pie-chart"></div>

            <ul class="legenda">
                <li><span class="boja rock"></span> Rock (6)</li>
                <li><span class="boja pop"></span> Pop (4)</li>
                <li><span class="boja rnb"></span> RnB (2)</li>
                <li><span class="boja metal"></span> Metal (1)</li>
            </ul>
        </section>

        <section class="graf-blok">
            <h2>Histogram žanrova</h2>

            <div class="histogram">
                <div class="red">
                    <span class="oznaka">Rock (6)</span>
                    <div class="traka-pozadina">
                        <div class="traka rock-sirina"></div>
                    </div>
                </div>

                <div class="red">
                    <span class="oznaka">Pop (4)</span>
                    <div class="traka-pozadina">
                        <div class="traka pop-sirina"></div>
                    </div>
                </div>

                <div class="red">
                    <span class="oznaka">RnB (2)</span>
                    <div class="traka-pozadina">
                        <div class="traka rnb-sirina"></div>
                    </div>
                </div>

                <div class="red">
                    <span class="oznaka">Metal (1)</span>
                    <div class="traka-pozadina">
                        <div class="traka metal-sirina"></div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025. Web programiranje</p>
    </footer>

</body>
</html>