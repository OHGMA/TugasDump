<?php

require_once "manusia.php";

class Mahasiswa extends Manusia 
{
    protected $NIM;
    protected $jurusan;
    protected $kelas;

    public function __construct($name, $NIM, $jurusan, $kelas) 
    {
        $this->name = $name;
        $this->NIM = $NIM;
        $this->jurusan = $jurusan;
        $this->kelas = $kelas;
    }

    public function getNim() 
    {
        return $this->NIM;
    }

    public function setNim($NIM) 
    {
        $this->NIM = $NIM;
    }

    public function getJurusan() 
    {
        return $this->jurusan;
    }

    public function setJurusan($jurusan) 
    {
        $this->jurusan = $jurusan;
    }

    public function getKelas() 
    {
        return $this->kelas;
    }

    public function setKelas($kelas) 
    {
        $this->kelas = $kelas;
    }
}