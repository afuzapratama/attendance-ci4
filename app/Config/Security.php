<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
    // CSRF
    public bool $csrfProtection = true;

    // <-- properti yang hilang (WAJIB ada di CI4.6.x)
    public bool $tokenRandomize = false; // boleh true juga, tapi false aman untuk kita

    public string $tokenName   = 'csrf_token';
    public string $headerName  = 'X-CSRF-TOKEN';
    public string $cookieName  = 'csrf_cookie';
    public int    $expires     = 7200;
    public bool   $regenerate  = false; // kita set false agar AJAX toggle nyaman
    public bool   $redirect    = true;
    public string $samesite    = 'Lax';

    // opsional, kalau mau exclude URI tertentu dari CSRF:
    // public array $excludedURIs = [];
}
