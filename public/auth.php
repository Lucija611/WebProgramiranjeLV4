<?php
session_start();
include('includes/db.php');

$greska = "";
$uspjeh = "";

// REGISTRACIJA
if (isset($_POST['registracija'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $lozinka = password_hash($_POST['lozinka'], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($con, "INSERT INTO korisnici (username, email, lozinka) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $lozinka);

    if (mysqli_stmt_execute($stmt)) {
        $uspjeh = "Registracija uspješna, možete se prijaviti.";
    } else {
        $greska = "Korisnik već postoji";
    }
}

// PRIJAVA
if (isset($_POST['prijava'])) {
    $username = $_POST['username'];
    $lozinka = $_POST['lozinka'];

    $stmt = mysqli_prepare($con, "SELECT * FROM korisnici WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $rezultat = mysqli_stmt_get_result($stmt);
    $korisnik = mysqli_fetch_assoc($rezultat);

    if ($korisnik && password_verify($lozinka, $korisnik['lozinka'])) {
        $_SESSION['korisnik_id'] = $korisnik['id'];
        $_SESSION['korisnik_username'] = $korisnik['username'];
        header('Location: index.php');
        exit();
    } else {
        $greska = "Pogrešno korisničko ime ili lozinka.";
    }
}

// ODJAVA
if (isset($_GET['odjava'])) {
    session_destroy();
    header('Location: auth.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Prijava / Registracija</title>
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
    <?php if ($greska): ?>
        <p style="color:red;"><?= $greska ?></p>
    <?php endif; ?>
    <?php if ($uspjeh): ?>
        <p style="color:green;"><?= $uspjeh ?></p>
    <?php endif; ?>

    <section class="uvod">
        <h2>Registracija</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Korisničko ime" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="password" name="lozinka" placeholder="Lozinka" required><br><br>
            <button type="submit" name="registracija">Registriraj se</button>
        </form>
    </section>

    <section class="uvod">
        <h2>Prijava</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Korisničko ime" required><br><br>
            <input type="password" name="lozinka" placeholder="Lozinka" required><br><br>
            <button type="submit" name="prijava">Prijavi se</button>
        </form>
    </section>
</main>

<footer>
    <p>&copy; 2025. Web programiranje</p>
</footer>

</body>
</html>