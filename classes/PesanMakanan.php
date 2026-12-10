<?php

class PesananMakanan
{
    // Encapsulation: property dibuat private agar tidak diubah langsung dari luar class
    private string $namaPemesan;
    private string $kodeMenu;
    private int $jumlahPorsi;
    private string $metodePesan;

    public function __construct(
        string $namaPemesan,
        string $kodeMenu,
        int $jumlahPorsi,
        string $metodePesan
    ) {
        $this->setNamaPemesan($namaPemesan);
        $this->setKodeMenu($kodeMenu);
        $this->setJumlahPorsi($jumlahPorsi);
        $this->setMetodePesan($metodePesan);
    }

    // Setter & Getter Nama Pemesan (Encapsulation)
    public function setNamaPemesan(string $nama): void
    {
        $this->namaPemesan = trim($nama);
    }

    public function getNamaPemesan(): string
    {
        return $this->namaPemesan;
    }

    // Setter & Getter Kode Menu
    public function setKodeMenu(string $kode): void
    {
        $this->kodeMenu = $kode;
    }

    public function getKodeMenu(): string
    {
        return $this->kodeMenu;
    }

    // Setter & Getter Jumlah Porsi
    public function setJumlahPorsi(int $jumlah): void
    {
        $this->jumlahPorsi = max(1, $jumlah);
    }

    public function getJumlahPorsi(): int
    {
        return $this->jumlahPorsi;
    }

    // Setter & Getter Metode Pesan
    public function setMetodePesan(string $metode): void
    {
        $this->metodePesan = $metode;
    }

    public function getMetodePesan(): string
    {
        return $this->metodePesan;
    }

    // Method 1: Menentukan menu & harga satuan dengan switch-case
    public function getDetailMenu(): array
    {
        switch ($this->kodeMenu) {
            case 'nasi_goreng':
                return ['nama' => 'Nasi Goreng Spesial', 'harga' => 20000];
            case 'ayam_geprek':
                return ['nama' => 'Paket Ayam Geprek', 'harga' => 18000];
            case 'mie_ayam':
                return ['nama' => 'Mie Ayam Bakso', 'harga' => 15000];
            case 'soto_ayam':
                return ['nama' => 'Soto Ayam Kampung', 'harga' => 17000];
            default:
                return ['nama' => 'Paket Hemat Reguler', 'harga' => 12000];
        }
    }

    // Method 2: Menghitung subtotal, diskon, biaya kemasan, dan total akhir dengan if
    public function hitungRincian(): array
    {
        $menu = $this->getDetailMenu();
        $subtotal = $menu['harga'] * $this->jumlahPorsi;

        // Diskon 10% jika subtotal >= Rp 50.000
        $diskon = 0;
        if ($subtotal >= 50000) {
            $diskon = (int) ($subtotal * 0.10);
        }

        // Biaya kemasan berdasarkan metode pemesanan
        $biayaKemasan = 0;
        if ($this->metodePesan === 'Take Away') {
            $biayaKemasan = 2000 * $this->jumlahPorsi;
        } elseif ($this->metodePesan === 'Delivery') {
            $biayaKemasan = 5000;
        }

        $totalAkhir = $subtotal - $diskon + $biayaKemasan;

        return [
            'nama_menu'     => $menu['nama'],
            'harga_satuan'  => $menu['harga'],
            'subtotal'      => $subtotal,
            'diskon'        => $diskon,
            'biaya_kemasan' => $biayaKemasan,
            'total_akhir'   => $totalAkhir,
        ];
    }
}