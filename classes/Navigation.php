<?php
class Navigation {
    private $menuItems;
    private $currentPage;
    private $brandName;
    private $brandLogo;
    
    public function __construct($currentPage = 'home') {
        $this->currentPage = $currentPage;
        $this->brandName = 'MyOrmawa';
        $this->brandLogo = 'assets/img/logo.png';
        $this->menuItems = [
            'beranda' => [
                'url' => '#home', 
                'label' => 'Beranda'
            ],
            'fitur' => [
                'url' => '#features', 
                'label' => 'Fitur'
            ],
            'tentang' => [
                'url' => '#about', 
                'label' => 'Tentang'
            ],
            'download' => [
                'url' => '#download', 
                'label' => 'Download'
            ],
            'kontak' => [
                'url' => '#contact', 
                'label' => 'Kontak'
            ]
        ];
    }
    
    public function getMenuItems() {
        return $this->menuItems;
    }
    
    public function getCurrentPage() {
        return $this->currentPage;
    }
    
    public function getBrandName() {
        return $this->brandName;
    }
    
    public function getBrandLogo() {
        return $this->brandLogo;
    }
    
    public function isActive($page) {
        return $this->currentPage === $page ? 'active' : '';
    }
    
    public function addMenuItem($key, $url, $label) {
        $this->menuItems[$key] = [
            'url' => $url,
            'label' => $label
        ];
    }
    
    public function removeMenuItem($key) {
        if (isset($this->menuItems[$key])) {
            unset($this->menuItems[$key]);
        }
    }
    
    public function setCurrentPage($page) {
        $this->currentPage = $page;
    }
    
    public function setBrand($name, $logo = '') {
        $this->brandName = $name;
        if ($logo) {
            $this->brandLogo = $logo;
        }
    }
}
?>