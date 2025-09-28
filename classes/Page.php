<?php
class Page {
    private $title;
    private $description;
    private $keywords;
    private $author;
    
    public function __construct($title = 'MyOrmawa - Revolusi Digital Organisasi Mahasiswa', $description = '', $keywords = '') {
        $this->title = $title;
        $this->description = $description ?: 'Platform digital terdepan untuk manajemen organisasi mahasiswa dengan fitur QR code, event management, dan analytics terintegrasi di Politeknik Negeri Jember.';
        $this->keywords = $keywords ?: 'organisasi mahasiswa, polije, QR code, manajemen event, absensi digital, student organization';
        $this->author = 'MyOrmawa Team';
    }
    
    public function getTitle() {
        return $this->title;
    }
    
    public function getDescription() {
        return $this->description;
    }
    
    public function getKeywords() {
        return $this->keywords;
    }
    
    public function getAuthor() {
        return $this->author;
    }
    
    public function setTitle($title) {
        $this->title = $title;
    }
    
    public function setDescription($description) {
        $this->description = $description;
    }
    
    public function setKeywords($keywords) {
        $this->keywords = $keywords;
    }
    
    public function getMetaTags() {
        return [
            'description' => $this->description,
            'keywords' => $this->keywords,
            'author' => $this->author,
            'og:title' => $this->title,
            'og:description' => $this->description,
            'og:type' => 'website',
            'og:url' => 'https://myormawa.polije.ac.id/',
            'og:image' => 'assets/img/og-image.jpg',
            'twitter:card' => 'summary_large_image',
            'twitter:title' => $this->title,
            'twitter:description' => $this->description,
            'twitter:image' => 'assets/img/og-image.jpg'
        ];
    }
}
?>