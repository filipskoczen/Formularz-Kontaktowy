<?php
$db = mysqli_connect("localhost", "root", "", "praktyki0804");
if (isset($_POST['imie']))
    mysqli_query($db, "INSERT INTO wiadomosci (imie, nazwisko, email, temat, tresc) VALUES ('$_POST[imie]','$_POST[nazwisko]','$_POST[email]','$_POST[temat]','$_POST[tresc]')");
$wynik = mysqli_query($db, "SELECT * FROM wiadomosci ORDER BY data_wyslania DESC");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularz kontaktowy</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h1>Formularz kontaktowy</h1>
        <p class="subtitle">Wypełnij formularz, a skontaktujemy się z Tobą.</p>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Imię *</label>
                    <input type="text" name="imie" placeholder="Wpisz imię" minlength="2" required>
                </div>
                <div class="form-group">
                    <label>Nazwisko *</label>
                    <input type="text" name="nazwisko" placeholder="Wpisz nazwisko" minlength="2" required>
                </div>
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" placeholder="przyklad@email.com" required>
            </div>
            <div class="form-group">
                <label>Temat wiadomości *</label>
                <input type="text" name="temat" placeholder="Temat wiadomości" required>
            </div>
            <div class="form-group">
                <label>Treść wiadomości *</label>
                <textarea name="tresc" placeholder="Napisz swoją wiadomość..." rows="5" required></textarea>
            </div>
            <button type="submit">Wyślij wiadomość</button>
        </form>
    </div>
    <div class="table-container">
        <h2>Zapisane wiadomości</h2>
        <table>
            <tr>
                <th>Lp.</th><th>Data</th><th>Imię</th><th>Nazwisko</th><th>Email</th><th>Temat</th><th>Treść</th>
            </tr>
            <?php $lp = 1; while ($w = mysqli_fetch_assoc($wynik)): ?>
            <tr>
                <td><?= $lp++ ?></td>
                <td><?= $w['data_wyslania'] ?></td>
                <td><?= $w['imie'] ?></td>
                <td><?= $w['nazwisko'] ?></td>
                <td><?= $w['email'] ?></td>
                <td><?= $w['temat'] ?></td>
                <td><?= $w['tresc'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
<?php mysqli_close($db); ?>
