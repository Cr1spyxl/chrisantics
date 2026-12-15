<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Libraries\ThrottlePolicy;

final class OwnerAuth extends Controller
{
    public function loginForm(): string
    {
        return view('auth/login', ['error' => session()->getFlashdata('error')]);
    }

    public function login()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $validEmail = strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
        $keys = [
            hash_hmac('sha256', $this->request->getIPAddress() . '|' . $email, (string) env('APP_ENCRYPTION_KEY', 'local-rate-limit-key')),
            hash_hmac('sha256', 'login-account|' . $email, (string) env('APP_ENCRYPTION_KEY', 'local-rate-limit-key')),
        ];
        if (config('App')->proxyIPs !== []) $keys[] = hash_hmac('sha256', 'login-ip|' . $this->request->getIPAddress(), (string) env('APP_ENCRYPTION_KEY', 'local-rate-limit-key'));
        if (! $this->allowed($keys)) {
            return redirect()->to('/login')->with('error', 'Unable to sign in. Check your details and try again.');
        }
        $owner = $validEmail ? db_connect()->table('owner_users')->where('email', $email)->get()->getRowArray() : null;
        if (! $owner || strlen($password) > 1024 || ! password_verify($password, $owner['password_hash'])) {
            $this->failed($keys);
            return redirect()->to('/login')->with('error', 'Unable to sign in. Check your details and try again.');
        }
        if (password_needs_rehash($owner['password_hash'], PASSWORD_DEFAULT)) {
            db_connect()->table('owner_users')->where('id', $owner['id'])->update(['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        }
        db_connect()->table('login_limits')->whereIn('bucket', $keys)->delete();
        session()->regenerate(true);
        session()->set(['owner_id' => (int) $owner['id'], 'owner_last_activity' => time()]);
        return redirect()->to('/owner');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('message', 'You are signed out.');
    }

    public function forgotForm(): string
    {
        return view('auth/forgot', ['message' => session()->getFlashdata('message')]);
    }

    public function forgot()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $validEmail = strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
        $keys = [
            hash_hmac('sha256', 'reset|' . $this->request->getIPAddress() . '|' . $email, (string) env('APP_ENCRYPTION_KEY', 'local-rate-limit-key')),
            hash_hmac('sha256', 'reset-account|' . $email, (string) env('APP_ENCRYPTION_KEY', 'local-rate-limit-key')),
        ];
        if ($this->allowed($keys)) {
            $this->failed($keys);
            $owner = $validEmail ? db_connect()->table('owner_users')->where('email', $email)->get()->getRowArray() : null;
            if ($owner) {
                $token = bin2hex(random_bytes(32));
                db_connect()->table('password_resets')->where('email_hash', hash('sha256', $email))->delete();
                db_connect()->table('password_resets')->insert([
                    'owner_id' => (int) $owner['id'], 'email_hash' => hash('sha256', $email), 'token_hash' => hash('sha256', $token),
                    'expires_at' => date('Y-m-d H:i:s', time() + 1800), 'created_at' => date('Y-m-d H:i:s'),
                ]);
                $mail = service('email');
                $mail->setTo($email)->setSubject('ChrisAntics password reset')
                    ->setMessage('Reset your password using this one-time link: ' . site_url('reset-password') . '#' . $token);
                $mail->send();
            }
        }
        return redirect()->to('/forgot-password')->with('message', 'If the account exists, reset instructions will be sent.');
    }

    public function resetForm(): string
    {
        return view('auth/reset', ['error' => session()->getFlashdata('error')]);
    }

    public function reset()
    {
        $token = (string) $this->request->getPost('token');
        $password = (string) $this->request->getPost('password');
        if (strlen($password) < 14 || strlen($password) > 1024 || strlen($token) !== 64) {
            return redirect()->back()->with('error', 'The reset link or password is invalid.');
        }
        $reset = db_connect()->table('password_resets')->where('token_hash', hash('sha256', $token))
            ->where('expires_at >=', date('Y-m-d H:i:s'))->get()->getRowArray();
        if (! $reset) {
            return redirect()->back()->with('error', 'The reset link or password is invalid.');
        }
        $db = db_connect();
        $db->table('owner_users')->where('id', $reset['owner_id'])->update([
            'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $db->table('password_resets')->where('owner_id', $reset['owner_id'])->delete();
        $session = session();
        $session->regenerate(true);
        return redirect()->to('/login')->with('error', 'Password updated. Sign in with the new password.');
    }

    private function allowed(array $buckets): bool
    {
        foreach ($buckets as $bucket) {
            $row = db_connect()->table('login_limits')->where('bucket', $bucket)->get()->getRowArray();
            if ($row && (int) $row['locked_until'] > time()) return false;
        }
        return true;
    }

    private function failed(array $buckets): void
    {
        $db = db_connect();
        $now = time();
        foreach ($buckets as $bucket) {
            $row = $db->table('login_limits')->where('bucket', $bucket)->get()->getRowArray();
            $data = ThrottlePolicy::next($row, $now);
            $data['bucket'] = $bucket;
            if ($row) $db->table('login_limits')->where('id', $row['id'])->update($data);
            else $db->table('login_limits')->insert($data);
        }
    }
}
