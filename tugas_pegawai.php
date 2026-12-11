
<?php

// Parent Class
class Pegawai {

    private $nip;
    private $nama;

    // Constructor
    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    // Getter dan Setter NIP
    public function getNip() {
        return $this->nip;
    }

    public function setNip($nip) {
        $this->nip = $nip;
    }

    // Getter dan Setter Nama
    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    // Final Method
    final public function getNipTetap() {
        return $this->nip;
    }

    // Method hitung gaji
    public function hitungGaji() {
        return 0;
    }
}


// Child Class Pegawai Tetap
class PegawaiTetap extends Pegawai {

    private $gajiPokok;
    private $tunjangan;

    public function __construct($nip, $nama, $gajiPokok, $tunjangan) {
        parent::__construct($nip, $nama);
        $this->gajiPokok = $gajiPokok;
        $this->tunjangan = $tunjangan;
    }

    // Overriding
    public function hitungGaji() {
        return $this->gajiPokok + $this->tunjangan;
    }
}


// Child Class Pegawai Kontrak
class PegawaiKontrak extends Pegawai {

    private $upahHarian;
    private $jumlahHari;

    public function __construct($nip, $nama, $upahHarian, $jumlahHari) {
        parent::__construct($nip, $nama);
        $this->upahHarian = $upahHarian;
        $this->jumlahHari = $jumlahHari;
    }

    // Overriding
    public function hitungGaji() {
        return $this->upahHarian * $this->jumlahHari;
    }
}


// Final Class
final class LaporanPegawai {

    public function tampilkan($daftarPegawai) {

        echo "<h2>Daftar Gaji Pegawai</h2>";

        foreach ($daftarPegawai as $pegawai) {

            echo "NIP: " . $pegawai->getNip() . "<br>";
            echo "Nama: " . $pegawai->getNama() . "<br>";

            echo "Total Gaji: Rp " .
                number_format($pegawai->hitungGaji(), 0, ',', '.') . "<br>";

            echo "<hr>";
        }
    }
}


// Menyimpan objek dalam array
$daftarPegawai = [

    new PegawaiTetap(
        "2530531007",
        "Fathur",
        5000000,
        1000000
    ),

    new PegawaiKontrak(
        "25305312",
        "Yogi",
        200000,
        25
    ),

    new PegawaiTetap(
        "2530531004",
        "Dhani",
        4500000,
        500000
    ),

    new PegawaiKontrak(
        "253056894",
        "KDM",
        150000,
        20
    )

];


// Menampilkan laporan
$laporan = new LaporanPegawai();
$laporan->tampilkan($daftarPegawai);

?>
