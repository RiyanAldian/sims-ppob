<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
         // cek apakah token ada
        // if (!session()->has('token')) {
        //     // kalau token hilang → redirect ke login
        //     return redirect()->to('/auth/login')->with('error', 'Sesi anda habis, silakan login kembali');
        // }

        // kalau token ada → lanjut render view
        return view('homepage');
    }
}
