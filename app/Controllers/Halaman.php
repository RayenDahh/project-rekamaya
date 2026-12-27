<?php

namespace App\Controllers;

// Halaman terlindungi disimpan di app/Halaman (bukan public), jadi tidak bisa dibuka langsung
class Halaman extends BaseController
{
    public function admin()
    {
        return $this->response->setHeader('Cache-Control', 'no-store')
            ->setBody((string) file_get_contents(APPPATH . 'Halaman/admin.html'));
    }

    public function daftar()
    {
        $user = session()->get('user');
        $info = json_encode($user, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        // samakan localStorage (untuk tampilan) dengan session
        $sisip = "<script>try{var u={$info};localStorage.setItem('role',u.role);"
            . "localStorage.setItem('username',u.username);localStorage.setItem('currentUser',JSON.stringify(u));}catch(e){}</script>";
        $html = (string) file_get_contents(APPPATH . 'Halaman/daftar.html');

        return $this->response->setHeader('Cache-Control', 'no-store')
            ->setBody(str_replace('<head>', '<head>' . $sisip, $html));
    }
}
