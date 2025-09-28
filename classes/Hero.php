<?php
class Hero {
    private $title;
    private $subtitle;
    private $description;
    private $ctaButtons;
    private $features;
    private $backgroundImage;
    private $heroImage;
    
    public function __construct() {
        $this->title = 'Revolusi Digital';
        $this->subtitle = 'Organisasi Mahasiswa Polije';
        $this->description = 'Platform terintegrasi untuk manajemen organisasi mahasiswa, event, dan sistem absensi QR code. Digitalisasi penuh untuk kemudahan administrasi dan peningkatan keterlibatan mahasiswa.';
        $this->heroImage = 'assets/img/hero-mockup.png';
        $this->backgroundImage = '';
        
        $this->ctaButtons = [
            [
                'text' => 'Download Aplikasi', 
                'class' => 'btn-primary me-3', 
                'icon' => 'download',
                'url' => '#download'
            ],
            [
                'text' => 'Login', 
                'class' => 'btn-outline-primary', 
                'icon' => 'arrow-right-circle',
                'url' => 'javascript:void(0)',
                'onclick' => 'openLoginModal()'
            ]
        ];
        
        $this->features = [
            [
                'icon' => 'patch-check-fill',
                'text' => 'Politeknik Negeri Jember',
                'color' => 'text-success'
            ],
            [
                'icon' => 'patch-check-fill',
                'text' => 'Sistem Terintegrasi',
                'color' => 'text-success'
            ],
            [
                'icon' => 'patch-check-fill',
                'text' => 'QR Code Technology',
                'color' => 'text-success'
            ]
        ];
    }
    
    // Getters
    public function getTitle() { 
        return $this->title; 
    }
    
    public function getSubtitle() { 
        return $this->subtitle; 
    }
    
    public function getDescription() { 
        return $this->description; 
    }
    
    public function getCtaButtons() { 
        return $this->ctaButtons; 
    }
    
    public function getFeatures() { 
        return $this->features; 
    }
    
    public function getHeroImage() { 
        return $this->heroImage; 
    }
    
    public function getBackgroundImage() { 
        return $this->backgroundImage; 
    }
    
    // Setters
    public function setTitle($title) {
        $this->title = $title;
    }
    
    public function setSubtitle($subtitle) {
        $this->subtitle = $subtitle;
    }
    
    public function setDescription($description) {
        $this->description = $description;
    }
    
    public function setHeroImage($image) {
        $this->heroImage = $image;
    }
    
    public function setBackgroundImage($image) {
        $this->backgroundImage = $image;
    }
    
    public function addCtaButton($text, $class, $icon, $url, $onclick = '') {
        $this->ctaButtons[] = [
            'text' => $text,
            'class' => $class,
            'icon' => $icon,
            'url' => $url,
            'onclick' => $onclick
        ];
    }
    
    public function addFeature($icon, $text, $color = 'text-success') {
        $this->features[] = [
            'icon' => $icon,
            'text' => $text,
            'color' => $color
        ];
    }
}
?>