<?php
class Statistics {
    private $stats;
    private $sectionTitle;
    private $sectionDescription;
    private $note;
    
    public function __construct() {
        $this->sectionTitle = 'Statistik <span class="text-gradient-primary">Platform</span>';
        $this->sectionDescription = 'Dampak nyata MyOrmawa dalam mendukung kegiatan organisasi mahasiswa di Politeknik Negeri Jember';
        $this->note = 'Data terupdate secara real-time';
        
        $this->stats = [
            [
                'number' => '27+',
                'label' => 'Unit Kegiatan Mahasiswa',
                'description' => 'Organisasi mahasiswa terdaftar',
                'color' => 'text-gradient-primary',
                'icon' => ''
            ],
            [
                'number' => '120+',
                'label' => 'Event Berhasil',
                'description' => 'Event yang telah diselenggarakan',
                'color' => 'text-gradient-primary',
                'icon' => ''
            ],
            [
                'number' => '3,410+',
                'label' => 'Mahasiswa Aktif',
                'description' => 'Pengguna terdaftar dalam sistem',
                'color' => 'text-gradient-primary',
                'icon' => ''
            ],
            [
                'number' => '90%',
                'label' => 'Tingkat Kepuasan',
                'description' => 'Rating kepuasan pengguna',
                'color' => 'text-gradient-primary',
                'icon' => ''
            ]
        ];
    }
    
    public function getStats() {
        return $this->stats;
    }
    
    public function getSectionTitle() {
        return $this->sectionTitle;
    }
    
    public function getSectionDescription() {
        return $this->sectionDescription;
    }
    
    public function getNote() {
        return $this->note;
    }
    
    public function addStat($number, $label, $description, $color = 'text-gradient-primary', $icon = '') {
        $this->stats[] = [
            'number' => $number,
            'label' => $label,
            'description' => $description,
            'color' => $color,
            'icon' => $icon
        ];
    }
    
    public function updateStat($index, $number, $label, $description, $color = 'text-gradient-primary', $icon = '') {
        if (isset($this->stats[$index])) {
            $this->stats[$index] = [
                'number' => $number,
                'label' => $label,
                'description' => $description,
                'color' => $color,
                'icon' => $icon
            ];
        }
    }
    
    public function removeStat($index) {
        if (isset($this->stats[$index])) {
            unset($this->stats[$index]);
            $this->stats = array_values($this->stats); // Reindex array
        }
    }
    
    public function setSectionTitle($title) {
        $this->sectionTitle = $title;
    }
    
    public function setSectionDescription($description) {
        $this->sectionDescription = $description;
    }
    
    public function setNote($note) {
        $this->note = $note;
    }
    
    public function getStatCount() {
        return count($this->stats);
    }
    
    public function getStatByIndex($index) {
        return isset($this->stats[$index]) ? $this->stats[$index] : null;
    }
}
?>