<?php

class Manusia
{
    protected $name;
    protected $nik = "1232123211232145";
    protected $umur; 

    public function getName()
    {
        return $this->name;
    }

    public function setNama($name)
    {
        $this->name = $name;
    }
    
    private function getNIK()
    {
        return $this->nik;
    }

    public function tampilkanNik()
    {
        return $this->nik;
    }
    
    public function getUmur()
    {
        return $this->umur;
    }

    public function setUmur($umur)
    {
        $this->umur = $umur;
    }

}