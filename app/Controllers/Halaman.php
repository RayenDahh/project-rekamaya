<?php

namespace App\Controllers;

class Halaman extends BaseController
{
    public function tampil(string $nama)
    {
        $this->response->setHeader('Cache-Control', 'no-store');

        return view('halaman/' . $nama, ['user' => session()->get('user')]);
    }
}
