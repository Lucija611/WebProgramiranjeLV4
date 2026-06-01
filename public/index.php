<?php
session_start();
include('includes/db.php');

$zanr = isset($_GET['zanr']) ? $_GET['zanr'] : '';
$godina = isset($_GET['godina']) ? intval($_GET['godina']) : 0;
$rating = isset($_GET['rating']) ? floatval($_GET['rating']) : 5.0;

$sql = "SELECT * FROM pjesme WHERE 1=1";

if ($zanr !== '') {
    $sql .= " AND zanr = '" . mysqli_real_escape_string($con, $zanr) . "'";
}
if ($godina > 0) {
    $sql .= " AND godina >= " . $godina;
}
if ($rating < 5.0) {
    $sql .= " AND popularnost <= " . $rating;
}

// uklanjanje iz playliste
if (isset($_GET['ukloni']) && isset($_SESSION['korisnik_id'])) {
    $id_pjesme = intval($_GET['ukloni']);
    $stmt = mysqli_prepare($con, "DELETE FROM playlista WHERE id_korisnika = ? AND id_pjesme = ?");
    mysqli_stmt_bind_param($stmt, "ii", $_SESSION['korisnik_id'], $id_pjesme);
    mysqli_stmt_execute($stmt);
}

// unos nove pjesme
$greska_unos = "";
$uspjeh_unos = "";

if (isset($_POST['nova_pjesma']) && isset($_SESSION['korisnik_id'])) {
    $naziv = trim($_POST['naziv']);
    $izvodac = trim($_POST['izvodac']);
    $zanr_unos = trim($_POST['zanr_unos']);
    $bpm = intval($_POST['bpm']);
    $godina_unos = intval($_POST['godina_unos']);
    $popularnost = floatval($_POST['popularnost']);
    $raspolozenje = trim($_POST['raspolozenje']);

    // validacija
    if (empty($naziv) || empty($izvodac) || empty($zanr_unos) || empty($raspolozenje)) {
        $greska_unos = "Sva polja su obavezna";
    } elseif ($godina_unos < 1900 || $godina_unos > 2025) {
        $greska_unos = "Godina mora biti između 1900 i 2025";
    } elseif ($bpm < 1 || $bpm > 300) {
        $greska_unos = "BPM mora biti između 1 i 300";
    } elseif ($popularnost < 4.0 || $popularnost > 5.0) {
        $greska_unos = "Popularnost mora biti između 4.0 i 5.0";
    } else {
        $stmt = mysqli_prepare($con, "INSERT INTO pjesme (naziv, izvodac, zanr, bpm, godina, popularnost, raspolozenje) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssidss", $naziv, $izvodac, $zanr_unos, $bpm, $godina_unos, $popularnost, $raspolozenje);
        if (mysqli_stmt_execute($stmt)) {
            $uspjeh_unos = "Pjesma uspješno dodana";
        }
    }
}

$rezultat = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Lista popularnih pjesama s prikazom žanra, godine i energije.">
    <meta name="keywords" content="music, glazba, pjesme, songs, rock, pop, rnb, metal">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.4.1/papaparse.min.js"></script>
    <title>Music list</title>
</head>
<body>

    <header>
        <h1>Lista pjesama</h1>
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
        <section class="uvod">
            <h2>O stranici</h2>
            <p>
                Na stranici su prikazana imena pjesama, izvođači, žanrovi, godine objave i energija pjesama.
            </p>
        </section>

        <section class="sadrzaj">
            <article class="tablica-dio">
                <h2>Tablica podataka o pjesmama</h2>

                <div class="tablica-omotac">
                    <table>
                        <thead>
                            <tr>
                                <th>Ime</th>
                                <th>Izvođač</th>
                                <th>Žanr</th>
                                <th>Godina</th>
                                <th>Energija</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Take Me Out</td><td>Franz Ferdinand</td><td>Rock</td><td>2005.</td><td>0.979</td></tr>
                            <tr><td>Mr. Brightside</td><td>The Killers</td><td>Pop</td><td>2004.</td><td>0.892</td></tr>
                            <tr><td>Wonderwall</td><td>Oasis</td><td>Pop</td><td>2006.</td><td>0.892</td></tr>
                            <tr><td>Come as You Are</td><td>Nirvana</td><td>RnB</td><td>1991.</td><td>0.826</td></tr>
                            <tr><td>Creep</td><td>Radiohead</td><td>RnB</td><td>2008.</td><td>0.879</td></tr>
                            <tr><td>Somebody Told Me</td><td>The Killers</td><td>Pop</td><td>2005.</td><td>0.430</td></tr>
                            <tr><td>Under the Bridge</td><td>Red Hot Chili Peppers</td><td>Pop</td><td>2003.</td><td>0.890</td></tr>
                            <tr><td>The Unforgiven</td><td>Metallica</td><td>Metal</td><td>1991.</td><td>0.725</td></tr>
                            <tr><td>Smells Like Teen Spirit</td><td>Nirvana</td><td>Rock</td><td>1991.</td><td>0.951</td></tr>
                            <tr><td>Seven Nation Army</td><td>The White Stripes</td><td>Rock</td><td>2003.</td><td>0.944</td></tr>
                            <tr><td>Boulevard of Broken Dreams</td><td>Green Day</td><td>Rock</td><td>2004.</td><td>0.918</td></tr>
                            <tr><td>Californication</td><td>Red Hot Chili Peppers</td><td>Rock</td><td>1999.</td><td>0.903</td></tr>
                            <tr><td>Use Somebody</td><td>Kings of Leon</td><td>Rock</td><td>2008.</td><td>0.887</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <aside class="slika-dio" aria-label="Prikaz fotografije povezane s glazbom">
                <h2>Fotografija</h2>

                <picture>
                    <source srcset="slika1.avif" media="(min-width: 769px)">
                    <img src="slika2.jpg" alt="Fotografija povezana s glazbom" class="responsive-slika">
                </picture>

                <a href="grafikon.php" class="gumb-link">Grafikoni žanrova</a>
            </aside>

            <!-- dodavanje nove pjesme -->
            <?php if (isset($_SESSION['korisnik_id'])): ?>
            <div class="uvod" style="margin-top: 20px;">
                <h2>Dodaj novu pjesmu</h2>

                <?php if ($greska_unos): ?>
                    <p style="color:red;"><?= $greska_unos ?></p>
                <?php endif; ?>
                <?php if ($uspjeh_unos): ?>
                    <p style="color:green;"><?= $uspjeh_unos ?></p>
                <?php endif; ?>

                <form method="POST">
                    <input type="text" name="naziv" placeholder="Naziv" required><br><br>
                    <input type="text" name="izvodac" placeholder="Izvođač" required><br><br>
                    <input type="text" name="zanr_unos" placeholder="Žanr" required><br><br>
                    <input type="number" name="bpm" placeholder="BPM" min="1" max="300" required><br><br>
                    <input type="number" name="godina_unos" placeholder="Godina" min="1900" max="2026" required><br><br>
                    <input type="number" name="popularnost" placeholder="Popularnost (4.0 - 5.0)" min="4" max="5" step="0.1" required><br><br>
                    <input type="text" name="raspolozenje" placeholder="Raspoloženje" required><br><br>
                    <button type="submit" name="nova_pjesma">Dodaj pjesmu</button>
                </form>
            </div>
            <?php endif; ?>



        </section>

        <section class="info">
            <h2>Dodatne informacije</h2>
            <p>
                U tablici su prikazane odabrane pjesme iz razdoblja od 1990-ih do 2010-ih.
            </p>
        </section>


        <section class="info">
            <div id="filteri">
                <form method="GET">
                    <select name="zanr">
                        <option value="">Žanr</option>
                        <option value="Synthwave" <?= $zanr=='Synthwave'?'selected':'' ?>>Synthwave</option>
                        <option value="Rock" <?= $zanr=='Rock'?'selected':'' ?>>Rock</option>
                        <option value="Electropop" <?= $zanr=='Electropop'?'selected':'' ?>>Electropop</option>
                        <option value="Pop" <?= $zanr=='Pop'?'selected':'' ?>>Pop</option>
                        <option value="Hard Rock" <?= $zanr=='Hard Rock'?'selected':'' ?>>Hard Rock</option>
                        <option value="Grunge" <?= $zanr=='Grunge'?'selected':'' ?>>Grunge</option>
                    </select>

                    <input type="range" name="rating" min="4" max="5" step="0.1"
                        value="<?= $rating ?>"
                        oninput="document.getElementById('rating-value').textContent = parseFloat(this.value).toFixed(1)">
                    <span id="rating-value"><?= number_format($rating, 1) ?></span>

                    <input type="number" name="godina" placeholder="Godina od" value="<?= $godina ?: '' ?>">

                    <button type="submit">Filtriraj</button>
                </form>
            </div>

            <div class="tablica-omotac">
                <table id="filtriranje-tablica">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Naziv</th>
                            <th>Izvođač</th>
                            <th>Žanr</th>
                            <th>BPM</th>
                            <th>Godina</th>
                            <th>Popularnost</th>
                            <th>Raspoloženje</th>
                            <?php if (isset($_SESSION['korisnik_id'])): ?>
                            <th>Dodaj</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($red = mysqli_fetch_assoc($rezultat)): ?>
                        <tr>
                            <td><?= $red['id'] ?></td>
                            <td><?= $red['naziv'] ?></td>
                            <td><?= $red['izvodac'] ?></td>
                            <td><?= $red['zanr'] ?></td>
                            <td><?= $red['bpm'] ?></td>
                            <td><?= $red['godina'] ?></td>
                            <td><?= $red['popularnost'] ?></td>
                            <td><?= $red['raspolozenje'] ?></td>
                            <?php if (isset($_SESSION['korisnik_id'])): ?>
                            <td>
                                <form method="POST" action="dodaj_u_playlistu.php">
                                    <input type="hidden" name="id_pjesme" value="<?= $red['id'] ?>">
                                    <button type="submit">Dodaj</button>
                                </form>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <aside id="playlista">
                <h2>Moja playlista</h2>
                <?php if (isset($_SESSION['korisnik_id'])): ?>
                    <?php
                    $stmt = mysqli_prepare($con, "SELECT p.* FROM pjesme p 
                        INNER JOIN playlista pl ON p.id = pl.id_pjesme 
                        WHERE pl.id_korisnika = ?");
                    mysqli_stmt_bind_param($stmt, "i", $_SESSION['korisnik_id']);
                    mysqli_stmt_execute($stmt);
                    $playlista = mysqli_stmt_get_result($stmt);
                    ?>
                    <ul id="lista-playliste">
                        <?php while ($p = mysqli_fetch_assoc($playlista)): ?>
                            <li>
                                <?= $p['naziv'] ?> - <?= $p['izvodac'] ?>
                                <a href="index.php?ukloni=<?= $p['id'] ?>">Ukloni</a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p><a href="auth.php">Prijavi se</a> za pristup playlisti.</p>
                <?php endif; ?>
            </aside>
        </section>
    </main>

    <?php if (isset($_GET['poruka'])): ?>
        <?php if ($_GET['poruka'] == 'dodano'): ?>
            <p style="color:green;"> </p>
        <?php elseif ($_GET['poruka'] == 'duplikat'): ?>
            <p style="color:red;">Pjesma je već u playlisti.</p>
        <?php endif; ?>
    <?php endif; ?>




    <footer>
        <p>&copy; 2025. Web programiranje</p>
    </footer>

</body>
</html>