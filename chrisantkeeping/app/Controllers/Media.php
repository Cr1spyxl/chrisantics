<?php

namespace App\Controllers;

use CodeIgniter\Controller;

final class Media extends Controller
{
    public function show(string $id)
    {
        return $this->serve((int) $id, false);
    }

    public function preview(string $id)
    {
        return $this->serve((int) $id, true);
    }

    private function serve(int $id, bool $preview)
    {
        $builder = db_connect()->table('media_assets')->where('id', $id);
        if (! $preview) $builder->where('is_published', 1);
        $media = $builder->get()->getRowArray();
        if (! $media || ! preg_match('/\A[a-f0-9]{32}\.jpg\z/', $media['storage_name'])) {
            return $this->response->setStatusCode(404);
        }
        $configuredStorage = trim((string) env('MEDIA_STORAGE_PATH', ''));
        $root = rtrim($configuredStorage !== '' ? $configuredStorage : WRITEPATH . 'uploads', DIRECTORY_SEPARATOR);
        $file = $root . DIRECTORY_SEPARATOR . $media['storage_name'];
        if (! is_file($file)) return $this->response->setStatusCode(404);
        return $this->response->setHeader('Content-Type', 'image/jpeg')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', $preview ? 'private, no-store' : 'public, max-age=86400')
            ->setBody(file_get_contents($file));
    }
}
