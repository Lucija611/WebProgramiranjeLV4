<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['korisnik_id'])) {
    header('Location: auth.php');
    exit();
}

if (isset($_POST['id_pjesme'])) {
    $id_pjesme = intval($_POST['id_pjesme']);
    $id_korisnika = $_SESSION['korisnik_id'];

    // provjera duplikata
    $stmt = mysqli_prepare($con, "SELECT * FROM playlista WHERE id_korisnika = ? AND id_pjesme = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id_korisnika, $id_pjesme);
    mysqli_stmt_execute($stmt);
    $rezultat = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($rezultat) > 0) {
        header('Location: index.php?poruka=duplikat');
    } else {
        $stmt2 = mysqli_prepare($con, "INSERT INTO playlista (id_korisnika, id_pjesme) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt2, "ii", $id_korisnika, $id_pjesme);
        mysqli_stmt_execute($stmt2);
        header('Location: index.php?poruka=dodano');
    }
    exit();
}

header('Location: index.php');
exit();
?>