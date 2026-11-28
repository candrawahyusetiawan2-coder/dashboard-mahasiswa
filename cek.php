
<?php

$folder = __DIR__ . DIRECTORY_SEPARATOR . 'partials';

echo "<h2>Tes Folder Baru</h2>";

echo "Lokasi: " . $folder . "<br><br>";

echo "Folder ditemukan: ";
var_dump(is_dir($folder));

echo "<br><br>";

if (is_dir($folder)) {

    echo "<b>Isi folder:</b><br>";

    echo "<pre>";
    print_r(scandir($folder));
    echo "</pre>";

} else {

    echo "Folder masih belum bisa dibaca.";

}

?>
