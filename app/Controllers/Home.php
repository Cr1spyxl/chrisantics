<?php

namespace App\Controllers;

class Home extends BaseController
{
    private array $photos = [
        ['file' => 'pheidolenoda.JPG', 'title' => 'Pheidole noda colony'],
        ['file' => 'careb.PNG', 'title' => 'Carebara diversa colony'],
        ['file' => 'carabe.png', 'title' => 'Carebara workers around the nest'],
        ['file' => 'carebcol.png', 'title' => 'Carebara up close'],
        ['file' => 'solenopsis.png', 'title' => 'Solenopsis geminata'],
        ['file' => 'odontomachus.png', 'title' => 'Odontomachus infandus'],
        ['file' => 'odontomachusegg.png', 'title' => 'Odontomachus egg'],
        ['file' => 'odontomachusfeeding.png', 'title' => 'A feeding moment'],
        ['file' => 'infasemiclaustral.png', 'title' => 'A semi-claustral queen'],
        ['file' => 'IMG_3394.PNG', 'title' => 'Trap-jaw queen on a towel'],
        ['file' => 'towerl.png', 'title' => 'A closer look at the queen'],
    ];

    public function index(): string
    {
        return view('home', ['photos' => array_slice($this->photos, 0, 4)]);
    }

    public function guide(): string { return view('guide'); }
    public function queen(): string { return view('queen'); }
    public function species(): string { return view('species'); }

    public function gallery(): string
    {
        return view('gallery', ['photos' => $this->photos]);
    }

    public function robots()
    {
        return $this->response->setContentType('text/plain')->setBody("User-agent: *\nAllow: /\nSitemap: " . site_url('sitemap.xml'));
    }

    public function sitemap()
    {
        $urls = [site_url('/'), site_url('guide'), site_url('species'), site_url('gallery')];
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $url) $xml .= '<url><loc>' . esc($url) . '</loc></url>';
        return $this->response->setContentType('application/xml')->setBody($xml . '</urlset>');
    }
}
