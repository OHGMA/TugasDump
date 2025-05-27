<?php
class akunBank 
{
    protected $accountNumber;
    protected $jmUang;
    protected $nama;

    public function __construct($nomorAkun, $nominal, $nama)
    {
        $this->accountNumber = $nomorAkun;
        $this->jmUang = $nominal;
        $this->nama = $nama;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function tambahUang($jumlah)
    {
        $this->jmUang += $jumlah;
    }

    public function kurangUang($jumlah)
    {
        if ($this->jmUang >= $jumlah) {
            $this->jmUang -= $jumlah;
        } else {
            echo "Jumlah uang tidak cukup";
        }
    }

    public function tampilUang()
    {
        return $this->jmUang;
    }

    public function hitungPajak()
    {
        return $this->jmUang * 0.11;
    }
}