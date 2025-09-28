<?php
class Features {
    private $features;
    private $sectionTitle;
    private $sectionDescription;
    
    public function __construct() {
        $this->sectionTitle = 'Fitur <span class="text-primary">Unggulan</span>';
        $this->sectionDescription = 'Solusi digital lengkap untuk manajemen organisasi mahasiswa dengan teknologi terdepan';
        
        $this->features = [
            [
                'icon' => '📝',
                'title' => 'Pendaftaran Dinamis',
                'description' => 'Sistem pendaftaran anggota yang fleksibel dan mudah digunakan dengan formulir yang dapat disesuaikan sesuai kebutuhan organisasi.',
                'color' => 'primary'
            ],
            [
                'icon' => '📅',
                'title' => 'Manajemen Event & Absensi QR',
                'description' => 'Kelola event dengan mudah dan sistem absensi otomatis menggunakan QR code untuk tracking kehadiran real-time.',
                'color' => 'info'
            ],
            [
                'icon' => '👥',
                'title' => 'Manajemen Ormawa',
                'description' => 'Dashboard lengkap untuk mengelola struktur organisasi, anggota, dan aktivitas organisasi mahasiswa.',
                'color' => 'success'
            ],
            [
                'icon' => '🔒',
                'title' => 'QR Code Technology',
                'description' => 'Teknologi QR code terintegrasi untuk absensi, registrasi event, dan verifikasi identitas anggota.',
                'color' => 'warning'
            ],
            [
                'icon' => '🛡️',
                'title' => 'Keamanan Data',
                'description' => 'Sistem keamanan berlapis dengan enkripsi data dan kontrol akses untuk melindungi informasi organisasi.',
                'color' => 'danger'
            ],
            [
                'icon' => '📊',
                'title' => 'Analytics & Reporting',
                'description' => 'Laporan komprehensif dan analytics untuk monitoring aktivitas organisasi dan engagement anggota.',
                'color' => 'secondary'
            ]
        ];
    }
    
    public function getFeatures() {
        return $this->features;
    }
    
    public function getSectionTitle() {
        return $this->sectionTitle;
    }
    
    public function getSectionDescription() {
        return $this->sectionDescription;
    }
    
    public function addFeature($icon, $title, $description, $color = 'primary') {
        $this->features[] = [
            'icon' => $icon,
            'title' => $title,
            'description' => $description,
            'color' => $color
        ];
    }
    
    public function removeFeature($index) {
        if (isset($this->features[$index])) {
            unset($this->features[$index]);
            $this->features = array_values($this->features); // Reindex array
        }
    }
    
    public function updateFeature($index, $icon, $title, $description, $color = 'primary') {
        if (isset($this->features[$index])) {
            $this->features[$index] = [
                'icon' => $icon,
                'title' => $title,
                'description' => $description,
                'color' => $color
            ];
        }
    }
    
    public function setSectionTitle($title) {
        $this->sectionTitle = $title;
    }
    
    public function setSectionDescription($description) {
        $this->sectionDescription = $description;
    }
    
    public function getFeatureCount() {
        return count($this->features);
    }
    
    public function getFeatureByIndex($index) {
        return isset($this->features[$index]) ? $this->features[$index] : null;
    }
}
?>