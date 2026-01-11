<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>No.1</h1>
    <?php
    $nilai=[72,65,73,78,75,74,90,81,87,65,55,69,72,78,79,91,100,40,67,77,86];
    $nilai_rata= array_sum($nilai)/count($nilai);
    $nilai_tertinggi= max($nilai);
    sort($nilai);
    $terendah = array_slice($nilai,0,7);

    echo "Nilai Rata - Rata :".$nilai_rata;   //nilai rata-rata
    echo "<br>";
    echo "Nilai Tertinggi :".$nilai_tertinggi;  //Nilai Tertinggi
    echo "<br>";
    echo "7 Nilai Terendah:";
    foreach ($terendah as $nilai_rendah) {
        echo $nilai_rendah . ",";
    }

    echo"<h1>No.2</h1>";
    function hitungHurufKecil($string) {
    $jumlah = 0;

    for ($i = 0; $i < strlen($string); $i++) {
        if (ctype_lower($string[$i])) {
            $jumlah++;
        }
    }

    return $jumlah;
    }

    echo " jumlah huruf kecil: ".hitungHurufKecil("Helo World");

    echo"<h1>No.3</h1>";
    function unigram($teks) {
        $teks = strtolower($teks);
        $teks = preg_replace('/[^a-z\s]/', '', $teks);
        $kata = preg_split('/\s+/', trim($teks));

        return $kata;
    }
    $kalimat = "Jakarta adalah ibukota negara Republik Indonesia";
    $hasil = unigram($kalimat);
    echo"Dari Kalimat : ".$kalimat;
    echo "<br>";
    echo "<br>";
    echo "Unigram : " . implode(", ", $hasil);
    echo"<br>";

    function bigram($teks) {
        $teks = strtolower($teks);
        $teks = preg_replace('/[^a-z\s]/', '', $teks);
        $kata = preg_split('/\s+/', trim($teks));

        $bigram = [];
        for ($i = 0; $i < count($kata) - 1; $i++) {
            $bigram[] = $kata[$i] . " " . $kata[$i + 1];
        }

        return $bigram;
    }
    $kalimat = "Jakarta adalah ibukota negara Republik Indonesia";
    $hasil = bigram($kalimat);
    echo "Bigram : " . implode(", ", $hasil);
    echo"<br>";
    function trigram($teks) {
        $teks = strtolower($teks);
        $teks = preg_replace('/[^a-z\s]/', '', $teks);
        $kata = preg_split('/\s+/', trim($teks));

        $trigram = [];
        for ($i = 0; $i < count($kata) - 2; $i += 3) {
            $trigram[] = $kata[$i] . " " . $kata[$i + 1] . " " . $kata[$i + 2];
        }

        return $trigram;
    }
    $kalimat = "Jakarta adalah ibukota negara Republik Indonesia";
    $hasil = trigram($kalimat);
    echo "Trigram : ".implode(", ", $hasil);

    echo"<h1>No.4</h1>";


    function tampilkanTabel() {
        echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse:collapse;text-align:center;'>";

        $angka = 1;
        for ($baris = 1; $baris <= 8; $baris++) {
            echo "<tr>";
            for ($kolom = 1; $kolom <= 8; $kolom++) {

                // pola hitam seperti pada gambar
                $hitam = false;

                if (
                    ($baris == 1 && in_array($kolom, [1,2,5,7])) ||
                    ($baris == 2 && in_array($kolom, [1,2,3,5,7])) ||
                    ($baris == 3 && in_array($kolom, [1,3,5,7])) ||
                    ($baris == 4 && in_array($kolom, [1,3,5,7])) ||
                    ($baris == 5 && in_array($kolom, [1,3,5,7])) ||
                    ($baris == 6 && in_array($kolom, [1,3,5,7])) ||
                    ($baris == 7 && in_array($kolom, [1,3,5,7])) ||
                    ($baris == 8 && in_array($kolom, [2,3,5,6]))
                ) {
                    $hitam = true;
                }

                if ($hitam) {
                    echo "<td style='background:black;color:white;'>$angka</td>";
                } else {
                    echo "<td>$angka</td>";
                }

                $angka++;
            }
            echo "</tr>";
        }

        echo "</table>";
    }

    // Panggil fungsi
    tampilkanTabel();
    echo"<br>";

    echo"<h1>No.5</h1>";
    function enkripsi($teks) {
        $hasil = '';
        $teks = strtoupper($teks);

        for ($i = 0; $i < strlen($teks); $i++) {
            $kode = ord($teks[$i]) - 65; // A=0
            $shift = $i + 1;

            if ($shift % 2 == 1) {
                // posisi ganjil → tambah
                $kode = ($kode + $shift) % 26;
            } else {
                // posisi genap → kurang
                $kode = ($kode - $shift + 26) % 26;
            }

            $hasil .= chr($kode + 65);
        }

        return $hasil;
    }

    // Contoh pemanggilan
    echo enkripsi("DFHKNQ");
        

    ?>
</body>
</html>
