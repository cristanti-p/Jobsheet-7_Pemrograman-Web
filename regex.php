<!DOCTYPE html>
<html>
    <head>
        <title>Regex Replace</title>
    </head>
    <body>

        <?php
            $pattern = '/apple/'; // Pola yang dicari
            $replacement = 'banana'; // Pengganti
            $text = 'I like apple pie'; // Teks asli

            // Proses penggantian
            $new_text = preg_replace($pattern, $replacement, $text);

            // Tampilkan hasil
            echo "Teks sebelum: " . $text . "<br>";
            echo "Teks sesudah: " . $new_text. "<br>";  
        ?>  

    </body>
</html>

<?php
$pattern = '/go{2,4}d/'; // Cocokkan "good", "goood", "goooood"
$text = 'god is good and goood and goooood';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}
?>

