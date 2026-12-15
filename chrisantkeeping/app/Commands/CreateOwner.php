<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

final class CreateOwner extends BaseCommand
{
    protected $group = 'Owner';
    protected $name = 'owner:create';
    protected $description = 'Create the first owner account without a default password.';
    protected $usage = 'owner:create <email>';
    protected $arguments = ['email' => 'Owner email address'];

    public function run(array $params)
    {
        $email = strtolower(trim((string) ($params[0] ?? '')));
        if (strlen($email) > 254 || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            CLI::error('Provide a valid owner email.');
            return EXIT_ERROR;
        }
        $db = db_connect();
        if ($db->table('owner_users')->countAllResults() > 0) {
            CLI::error('An owner already exists.');
            return EXIT_ERROR;
        }
        $password = $this->hiddenPassword();
        if (! is_string($password) || strlen($password) < 14) {
            CLI::error('Use a password with at least 14 characters.');
            return EXIT_ERROR;
        }
        $db->table('owner_users')->insert([
            'owner_slot' => 1,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        CLI::write('Owner account created.');
        return EXIT_SUCCESS;
    }

    private function hiddenPassword(): ?string
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $script = '$p = Read-Host \'Owner password\' -AsSecureString; $b = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($p); try { [Runtime.InteropServices.Marshal]::PtrToStringBSTR($b) } finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($b) }';
            $password = shell_exec('powershell -NoProfile -Command ' . escapeshellarg($script));
            return is_string($password) ? rtrim($password, "\r\n") : null;
        }

        if (! function_exists('posix_isatty') || ! posix_isatty(STDIN)) {
            CLI::error('Run this command in an interactive terminal so the password can be entered without echo.');
            return null;
        }

        $state = trim((string) shell_exec('stty -g'));
        if ($state === '') return null;
        CLI::write('Owner password (hidden): ', 'green', 'black');
        exec('stty -echo');
        try {
            $password = fgets(STDIN);
        } finally {
            exec('stty ' . escapeshellarg($state));
            CLI::newLine();
        }
        return is_string($password) ? rtrim($password, "\r\n") : null;
    }
}
