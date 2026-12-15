<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Libraries\ImageUploadPolicy;

final class Owner extends Controller
{
    public function index(): string
    {
        return $this->dashboard();
    }

    public function editColony(string $id): string
    {
        $row = db_connect()->table('colonies')->where('id', (int) $id)->get()->getRowArray();
        if (! $row) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return $this->dashboard(['colony' => $row]);
    }

    public function editPost(string $id): string
    {
        $row = db_connect()->table('journal_entries')->where('id', (int) $id)->get()->getRowArray();
        if (! $row) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return $this->dashboard(['post' => $row]);
    }

    private function dashboard(array $editing = []): string
    {
        $db = db_connect();
        return view('owner/dashboard', [
            'colonies' => $db->table('colonies')->orderBy('id', 'DESC')->get()->getResultArray(),
            'posts' => $db->table('journal_entries')->orderBy('id', 'DESC')->get()->getResultArray(),
            'media' => $db->table('media_assets')->orderBy('id', 'DESC')->get()->getResultArray(),
            'logs' => $db->table('care_logs')->orderBy('id', 'DESC')->get()->getResultArray(),
            'message' => session()->getFlashdata('message'),
            'editingColony' => $editing['colony'] ?? null,
            'editingPost' => $editing['post'] ?? null,
        ]);
    }

    public function saveColony(?string $id = null)
    {
        $name = trim((string) $this->request->getPost('name'));
        $summary = trim((string) $this->request->getPost('summary'));
        $description = trim((string) $this->request->getPost('description'));
        if ($name === '' || mb_strlen($name) > 120 || mb_strlen($summary) > 500 || mb_strlen($description) > 10000) return $this->invalid();
        $slug = $this->slug($name);
        $data = ['slug' => $slug, 'name' => $name, 'summary' => $summary, 'description' => $description,
            'is_published' => $this->request->getPost('is_published') === '1' ? 1 : 0, 'updated_at' => date('Y-m-d H:i:s')];
        $db = db_connect();
        $existing = $id !== null ? $db->table('colonies')->where('id', (int) $id)->get()->getRowArray() : null;
        $duplicate = $db->table('colonies')->where('slug', $slug)->get()->getRowArray();
        if ($id !== null && ! $existing) return $this->invalid();
        if ($duplicate && (! $existing || (int) $duplicate['id'] !== (int) $existing['id'])) return $this->invalid();
        if ($existing) $db->table('colonies')->where('id', $existing['id'])->update($data);
        else $db->table('colonies')->insert($data + ['created_at' => date('Y-m-d H:i:s')]);
        return redirect()->to('/owner')->with('message', 'Colony profile saved.');
    }

    public function savePost(?string $id = null)
    {
        $title = trim((string) $this->request->getPost('title'));
        $excerpt = trim((string) $this->request->getPost('excerpt'));
        $body = trim((string) $this->request->getPost('body'));
        $youtubeURL = (string) $this->request->getPost('youtube_url');
        $videoId = $this->youtubeId($youtubeURL);
        if ($title === '' || mb_strlen($title) > 180 || mb_strlen($excerpt) > 500 || $body === '' || mb_strlen($body) > 20000 || ($youtubeURL !== '' && ! $videoId)) return $this->invalid();
        $slug = $this->slug($title);
        $published = $this->request->getPost('is_published') === '1';
        $data = ['slug' => $slug, 'title' => $title, 'excerpt' => $excerpt, 'body' => $body, 'youtube_id' => $videoId,
            'is_published' => $published ? 1 : 0, 'published_at' => $published ? date('Y-m-d H:i:s') : null, 'updated_at' => date('Y-m-d H:i:s')];
        $db = db_connect();
        $existing = $id !== null ? $db->table('journal_entries')->where('id', (int) $id)->get()->getRowArray() : null;
        $duplicate = $db->table('journal_entries')->where('slug', $slug)->get()->getRowArray();
        if ($id !== null && ! $existing) return $this->invalid();
        if ($duplicate && (! $existing || (int) $duplicate['id'] !== (int) $existing['id'])) return $this->invalid();
        if ($existing) $db->table('journal_entries')->where('id', $existing['id'])->update($data);
        else $db->table('journal_entries')->insert($data + ['created_at' => date('Y-m-d H:i:s')]);
        return redirect()->to('/owner')->with('message', $published ? 'Journal entry published.' : 'Draft saved.');
    }

    public function deleteColony(string $id)
    {
        db_connect()->table('colonies')->where('id', (int) $id)->delete();
        return redirect()->to('/owner')->with('message', 'Colony profile deleted.');
    }

    public function deletePost(string $id)
    {
        db_connect()->table('journal_entries')->where('id', (int) $id)->delete();
        return redirect()->to('/owner')->with('message', 'Journal entry deleted.');
    }

    public function upload()
    {
        $file = $this->request->getFile('photo');
        if (! $file || ! $file->isValid() || $file->hasMoved() || $file->getSize() > 8 * 1024 * 1024) return $this->invalid();
        $extension = strtolower($file->getClientExtension());
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getTempName());
        $size = getimagesize($file->getTempName());
        if (! $size || ! ImageUploadPolicy::allows($extension, $mime, $file->getSize(), (int) $size[0], (int) $size[1])) return $this->invalid();
        $image = @imagecreatefromstring(file_get_contents($file->getTempName()));
        if (! $image) return $this->invalid();
        $configuredStorage = trim((string) env('MEDIA_STORAGE_PATH', ''));
        $root = rtrim($configuredStorage !== '' ? $configuredStorage : WRITEPATH . 'uploads', DIRECTORY_SEPARATOR);
        if (! is_dir($root) && ! mkdir($root, 0700, true) && ! is_dir($root)) return $this->invalid();
        $name = bin2hex(random_bytes(16)) . '.jpg';
        $target = $root . DIRECTORY_SEPARATOR . $name;
        ob_start();
        $encoded = imagejpeg($image, null, 86) ? ob_get_contents() : false;
        ob_end_clean();
        imagedestroy($image);
        if (! is_string($encoded)) return $this->invalid();
        $handle = @fopen($target, 'xb');
        if (! $handle) return $this->invalid();
        $written = fwrite($handle, $encoded);
        fclose($handle);
        if ($written !== strlen($encoded)) { unlink($target); return $this->invalid(); }
        chmod($target, 0600);
        $caption = trim((string) $this->request->getPost('caption'));
        $alt = trim((string) $this->request->getPost('alt_text'));
        if (mb_strlen($caption) > 240 || mb_strlen($alt) > 180) { unlink($target); return $this->invalid(); }
        try {
            db_connect()->table('media_assets')->insert(['storage_name' => $name, 'caption' => $caption, 'alt_text' => $alt,
                'mime_type' => 'image/jpeg', 'byte_size' => filesize($target), 'is_published' => 0, 'created_at' => date('Y-m-d H:i:s')]);
        } catch (\Throwable $exception) {
            if (is_file($target)) unlink($target);
            throw $exception;
        }
        return redirect()->to('/owner')->with('message', 'Photo uploaded as a private draft.');
    }

    public function publishMedia(string $id)
    {
        $db = db_connect();
        $db->table('media_assets')->where('id', (int) $id)->update(['is_published' => 1]);
        return redirect()->to('/owner')->with('message', 'Photo visibility updated.');
    }

    public function deleteMedia(string $id)
    {
        $db = db_connect();
        $row = $db->table('media_assets')->where('id', (int) $id)->get()->getRowArray();
        if ($row && preg_match('/\A[a-f0-9]{32}\.jpg\z/', $row['storage_name'])) {
            $configuredStorage = trim((string) env('MEDIA_STORAGE_PATH', ''));
            $root = rtrim($configuredStorage !== '' ? $configuredStorage : WRITEPATH . 'uploads', DIRECTORY_SEPARATOR);
            $path = $root . DIRECTORY_SEPARATOR . $row['storage_name'];
            if (is_file($path)) unlink($path);
            $db->table('media_assets')->where('id', (int) $id)->delete();
        }
        return redirect()->to('/owner')->with('message', 'Photo deleted.');
    }

    public function saveCareLog()
    {
        $title = trim((string) $this->request->getPost('title'));
        $body = trim((string) $this->request->getPost('body'));
        if ($title === '' || mb_strlen($title) > 180 || $body === '' || mb_strlen($body) > 10000) return $this->invalid();
        db_connect()->table('care_logs')->insert(['title' => $title, 'body' => $body, 'is_private' => 1, 'created_at' => date('Y-m-d H:i:s')]);
        return redirect()->to('/owner')->with('message', 'Private care log saved.');
    }

    public function deleteCareLog(string $id)
    {
        db_connect()->table('care_logs')->where('id', (int) $id)->delete();
        return redirect()->to('/owner')->with('message', 'Private care note deleted.');
    }

    private function invalid() { return redirect()->to('/owner')->with('message', 'The submitted content or file was invalid.'); }
    private function slug(string $text): string { $slug = trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($text)), '-'); return substr($slug ?: bin2hex(random_bytes(8)), 0, 110); }
    private function youtubeId(string $url): ?string
    {
        if ($url === '' || strlen($url) > 2048) return null;
        $parts = parse_url($url);
        if (! is_array($parts)) return null;
        $host = strtolower($parts['host'] ?? '');
        if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass'])
            || (isset($parts['port']) && (int) $parts['port'] !== 443)) return null;
        $id = null;
        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true) && ($parts['path'] ?? '') === '/watch') {
            parse_str($parts['query'] ?? '', $q);
            $id = $q['v'] ?? null;
        }
        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) $id = trim($parts['path'] ?? '', '/');
        return is_string($id) && preg_match('/\A[A-Za-z0-9_-]{11}\z/', $id) ? $id : null;
    }
}
