<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function __construct()
    {
        // Kalau perlu load helper
        helper(['form', 'url']);
    }

    
    public function register()
    {
        helper(['form']);

        // Kalau request POST → proses form
        if ($this->request->getMethod() === 'post') {
            $email           = $this->request->getPost('email');
            $namaDepan       = $this->request->getPost('nama_depan');
            $namaBelakang    = $this->request->getPost('nama_belakang');
            $password        = $this->request->getPost('password');
            $confirmPassword = $this->request->getPost('confirm_password');

            // Validasi sederhana
            if ($password !== $confirmPassword) {
                return redirect()->to('/auth/register')
                                 ->withInput()
                                 ->with('error', 'Password dan konfirmasi tidak sama');
            }

            // Kirim ke API eksternal
            $client = \Config\Services::curlrequest();

            try {
                $response = $client->post('https://take-home-test-api.nutech-integrasi.com/registration', [
                    'json' => [
                        'email'      => $email,
                        'first_name' => $namaDepan,
                        'last_name'  => $namaBelakang,
                        'password'   => $password
                    ],
                    'http_errors' => false
                ]);

                $result = json_decode($response->getBody());

                // API berhasil
                if (isset($result->status) && $result->status == 0) {
                    return redirect()->to('/auth/login')
                                     ->with('success', 'Registrasi berhasil, silakan login');
                }

                // API gagal → tampilkan pesan dari server
                return redirect()->to('/auth/register')
                                 ->withInput()
                                 ->with('error', $result->message ?? 'Registrasi gagal');

            } catch (\Exception $e) {
                return redirect()->to('/auth/register')
                                 ->withInput()
                                 ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        // Kalau GET → tampilkan form
        return view('auth/register');
    }

    public function login()
    {
        return view('auth/login');
    }
    public function logout()
    {
        session()->destroy();
         return redirect()->to('/auth/login')->with('success', 'Berhasil logout');
    }
}
