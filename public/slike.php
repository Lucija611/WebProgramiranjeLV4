<?php
session_start();
include('includes/db.php');

// ocjenjivanje
if (isset($_POST['ocjena']) && isset($_SESSION['korisnik_id'])) {
    $id_slike = intval($_POST['id_slike']);
    $ocjena = intval($_POST['ocjena']);
    $id_korisnika = $_SESSION['korisnik_id'];

    // provjeri postoji li već ocjena
    $stmt = mysqli_prepare($con, "SELECT * FROM ocjene WHERE id_korisnika = ? AND id_slike = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id_korisnika, $id_slike);
    mysqli_stmt_execute($stmt);
    $rezultat = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($rezultat) > 0) {
        // ažuriraj postojeću ocjenu
        $stmt2 = mysqli_prepare($con, "UPDATE ocjene SET ocjena = ?, vrijeme_ocjene = NOW() WHERE id_korisnika = ? AND id_slike = ?");
        mysqli_stmt_bind_param($stmt2, "iii", $ocjena, $id_korisnika, $id_slike);
        mysqli_stmt_execute($stmt2);
    } else {
        // dodaj novu ocjenu
        $stmt2 = mysqli_prepare($con, "INSERT INTO ocjene (id_korisnika, id_slike, ocjena) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt2, "iii", $id_korisnika, $id_slike, $ocjena);
        mysqli_stmt_execute($stmt2);
    }
}

// dohvati slike iz baze
$slike = mysqli_query($con, "SELECT * FROM slike");
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="galerija izvođača">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_slike.css">
    <title>Galerija</title>
</head>
<body>

    <header>
        <h1>Galerija izvođača</h1>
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
            <section class="galerija">
                <h2>Izvođači</h2>

                <?php while ($slika = mysqli_fetch_assoc($slike)): ?>
                
                <?php
                // prosječna ocjena za ovu sliku
                $id_slike = $slika['id'];
                $avg_stmt = mysqli_prepare($con, "SELECT AVG(ocjena) as prosjek FROM ocjene WHERE id_slike = ?");
                mysqli_stmt_bind_param($avg_stmt, "i", $id_slike);
                mysqli_stmt_execute($avg_stmt);
                $avg_rezultat = mysqli_stmt_get_result($avg_stmt);
                $avg_red = mysqli_fetch_assoc($avg_rezultat);
                $prosjek = $avg_red['prosjek'] ? number_format($avg_red['prosjek'], 1) : 'Nema ocjena';
                ?>

                <figure class="galerija-slika">
                    <a href="#slika<?= $slika['id'] ?>">
                        <img src="<?= $slika['putanja'] ?>" alt="<?= $slika['opis'] ?>" loading="lazy">
                    </a>
                    <figcaption><?= $slika['opis'] ?></figcaption>
                    
                    <p>Prosječna ocjena: <strong><?= $prosjek ?></strong></p>

                    <?php if (isset($_SESSION['korisnik_id'])): ?>
                    <form method="POST">
                        <input type="hidden" name="id_slike" value="<?= $slika['id'] ?>">
                        <select name="ocjena">
                            <option value="1">⭐</option>
                            <option value="2">⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="5">⭐⭐⭐⭐⭐</option>
                        </select>
                        <button type="submit">Ocijeni</button>
                    </form>
                    <?php else: ?>
                        <p><a href="auth.php">Prijavi se</a> za ocjenjivanje.</p>
                    <?php endif; ?>
                </figure>

                <?php endwhile; ?>
            </section>

            <!-- lightbox -->
            <?php
            mysqli_data_seek($slike, 0);
            $slike2 = mysqli_query($con, "SELECT * FROM slike");
            while ($slika = mysqli_fetch_assoc($slike2)): ?>
            <div id="slika<?= $slika['id'] ?>" class="lightbox">
                <a href="#" class="zatvori">Zatvori</a>
                <img src="<?= $slika['putanja'] ?>" alt="<?= $slika['opis'] ?> velika slika">
            </div>
            <?php endwhile; ?>

        </main>

    <footer>
        <p>&copy; 2025. Web programiranje</p>
    </footer>

</body>
</html>