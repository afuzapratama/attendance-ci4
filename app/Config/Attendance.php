<?php
namespace App\Config;
use CodeIgniter\Config\BaseConfig;

class Attendance extends BaseConfig
{
    public float $weightH = 1.0;
    public float $weightI = 0.9;
    public float $weightS = 0.9;
    public float $weightA = 0.0;
}
