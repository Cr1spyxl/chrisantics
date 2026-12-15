<?php

namespace App\Controllers;

final class Health extends BaseController
{
    public function index()
    {
        return $this->response->setJSON(['status' => 'ok'])->setHeader('Cache-Control', 'no-store');
    }
}
