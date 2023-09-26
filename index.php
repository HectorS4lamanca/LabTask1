<html>
<head>
    <link rel="stylesheet" type="text/css" href="Lab1CSS.css">
</head>
<body>
    <h1>KRITERIA PENILAIAN TOURNAMENT E-SUKAN PERLIS</h1>
<div class="container">
    <?php
    $dataTabel = [
        [
            1,
            "PENGENALAN PROJEK",
            [
                ["i. Pengenalan dan latar belakang projek", 10], 
                ["ii. Pengiraan kos perbelanjaan projek", 10]
            ],
        ],

        [
            2,
            "ANALISA PROJEK",
            [
                ["i. Menerima cadangan dan pandangan dari semua ahli", 10],
                ["ii. Kesinambungan idea antara semua ahli", 10],
                ["iii. Persembahan cadangan yang baik dan tersusun", 10],
            ],
        ],

        [
            3,
            "ANALISA MASALAH",
            [
                ["i. Cadangan masalah yang dihadapi", 10],
                ["ii. Cadangan penyelesaian masalah oleh semua ahli", 10],
                ["iii. Pelaksanaan kerjasama dengan pihak penaja", 15],
            ],
        ],

        [
            4,
            "HASIL PROJEK",
            [
                ["i. Vanue tournament diatur mengikut prosedur", 10],
                ["ii. Tournament berjalan dengan baik dan mengikut prosedur", 10],
            ],
        ],
    ];

    function countRows($item) {
        return count($item) + 1;
    }
    
    echo "<table>";
    echo "<tr><tH>No</th><th>KRITERIA PENILAIAN</th><th>Markah</th></tr>";

    foreach ($dataTabel as $row) {
        $numberKriteria = $row[0];
        $namaKriteria = $row[1];
        $itemKriteria = $row[2];
        $rowSpan = countRows($itemKriteria);
        
        echo "<tr><td class='marginNumber' rowspan='$rowSpan'><center>$numberKriteria</center></td><td colspan='3'><b><i>$namaKriteria</i></b></td></tr>";

        foreach ($itemKriteria as $item) {
            $namaItem = $item[0];
            $skorItem = $item[1];
            echo "<tr><td>$namaItem</td><td><center>$skorItem</center></td></tr>";
        }
    }
    echo "</table>";
    ?>
</div>
</body>
</html>