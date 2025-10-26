<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengamankan input agar tidak bisa menjalankan script
    $input = $_POST['input'];
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');

    // Memeriksa apakah email valid
    $email = $_POST['email'];
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesanEmail = "Email valid dan aman";
    } else {
        $pesanEmail = "Email tidak valid";
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>HTML Aman</title>
    </head>
    <body>
        <form method="post" action="">
            <label>Input:</label>
            <input type="text" name="input" required><br><br>

            <label>Email:</label>
            <input type="text" name="email" required><br><br>

            <input type="submit" value="Kirim">
        </form>

        <?php if (!empty($input) || !empty($email)) : ?>
            <h3>Hasil Input</h3>
            <p>Input: <?= $input ?></p>
        <p>Email: <?= $pesanEmail ?></p>
        <?php endif; ?>

    </body>
</html>
