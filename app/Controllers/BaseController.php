<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = [];
    protected $currentUser;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // ### TAMBAHKAN BARIS INI ###
        // Mengatur zona waktu default untuk seluruh aplikasi
        date_default_timezone_set('Asia/Jakarta');

        // Memuat helper dan menyiapkan data pengguna
        helper('auth');
        $this->currentUser = user_profile();

        // Membagikan data $currentUser ke semua view secara otomatis
        \Config\Services::renderer()->setData(['currentUser' => $this->currentUser]);
    }
}