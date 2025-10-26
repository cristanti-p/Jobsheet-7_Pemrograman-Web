<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selectedBuah = $_POST['buah'];
    
    if (isset($_POST['warna'])) {
        $selectedWarna = $_POST['warna'];
    } else {
        $selectedWarna = [];
    }

    $selectedJenisKelasmin = $_POST['jenis_kelamin'];

    echo "Anda tidak memilih buah: " . $selectedBuah ."<br>";

    if (!empty($selectedWarna)) {
        echo "Warna favorit Anda: ". implode(",", $selectedWarna) ."<br>";
    } else {
        echo "Anda tidak memilih warna favorit.<br>";
    }
}
?>