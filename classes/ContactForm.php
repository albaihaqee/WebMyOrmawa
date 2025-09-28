<?php
class ContactForm {
    private $fields;
    private $contactInfo;
    private $sectionTitle;
    private $sectionDescription;
    private $formTitle;
    private $formDescription;
    
    public function __construct() {
        $this->sectionTitle = 'Hubungi <span class="text-gradient-primary">Kami</span>';
        $this->sectionDescription = 'Ada pertanyaan tentang MyOrmawa? Tim kami siap membantu Anda dengan senang hati';
        $this->formTitle = 'Kirim Pesan';
        $this->formDescription = 'Isi formulir di bawah ini dan kami akan segera merespons';
        
        $this->fields = [
            'name' => [
                'type' => 'text',
                'label' => 'Nama Lengkap',
                'placeholder' => 'Masukkan nama lengkap Anda',
                'required' => true,
                'validation' => 'required|min:3|max:50'
            ],
            'email' => [
                'type' => 'email',
                'label' => 'Email',
                'placeholder' => 'masukkan@email.anda',
                'required' => true,
                'validation' => 'required|email'
            ],
            'message' => [
                'type' => 'textarea',
                'label' => 'Pesan',
                'placeholder' => 'Tulis pesan Anda di sini...',
                'required' => true,
                'validation' => 'required|min:10|max:500',
                'rows' => 5
            ]
        ];
        
        $this->contactInfo = [
            'email' => 'hello@myormawa.com',
            'phone' => '+62 331 123 4567',
            'address' => 'Politeknik Negeri Jember',
            'full_address' => 'Jl. Mastrip 164, Jember 68121',
            'city' => 'Jember',
            'province' => 'Jawa Timur',
            'country' => 'Indonesia',
            'hours' => [
                'weekday' => 'Senin - Jumat: 08:00 - 17:00',
                'saturday' => 'Sabtu: 08:00 - 12:00',
                'sunday' => 'Minggu: Tutup'
            ],
            'social_media' => [
                'instagram' => '@myormawa',
                'twitter' => '@myormawa',
                'facebook' => 'MyOrmawa Official',
                'youtube' => 'MyOrmawa Channel'
            ]
        ];
    }
    
    public function getFields() {
        return $this->fields;
    }
    
    public function getContactInfo() {
        return $this->contactInfo;
    }
    
    public function getSectionTitle() {
        return $this->sectionTitle;
    }
    
    public function getSectionDescription() {
        return $this->sectionDescription;
    }
    
    public function getFormTitle() {
        return $this->formTitle;
    }
    
    public function getFormDescription() {
        return $this->formDescription;
    }
    
    public function processForm($data) {
        $errors = [];
        $result = ['success' => false, 'message' => '', 'errors' => []];
        
        // Validate each field
        foreach ($this->fields as $fieldName => $fieldConfig) {
            $value = isset($data[$fieldName]) ? trim($data[$fieldName]) : '';
            $fieldErrors = $this->validateField($fieldName, $value, $fieldConfig);
            
            if (!empty($fieldErrors)) {
                $errors[$fieldName] = $fieldErrors;
            }
        }
        
        if (!empty($errors)) {
            $result['errors'] = $errors;
            $result['message'] = 'Mohon perbaiki kesalahan pada formulir.';
            return $result;
        }
        
        // Sanitize data
        $sanitizedData = [];
        foreach ($data as $key => $value) {
            if (isset($this->fields[$key])) {
                $sanitizedData[$key] = $this->sanitizeInput($value, $this->fields[$key]['type']);
            }
        }
        
        // Process the form (save to database, send email, etc.)
        $processed = $this->saveContact($sanitizedData);
        
        if ($processed) {
            $result['success'] = true;
            $result['message'] = 'Pesan berhasil dikirim! Tim kami akan menghubungi Anda segera.';
        } else {
            $result['message'] = 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.';
        }
        
        return $result;
    }
    
    private function validateField($fieldName, $value, $config) {
        $errors = [];
        $rules = isset($config['validation']) ? explode('|', $config['validation']) : [];
        
        foreach ($rules as $rule) {
            $ruleParts = explode(':', $rule);
            $ruleName = $ruleParts[0];
            $ruleValue = isset($ruleParts[1]) ? $ruleParts[1] : null;
            
            switch ($ruleName) {
                case 'required':
                    if (empty($value)) {
                        $errors[] = ucfirst($fieldName) . ' wajib diisi.';
                    }
                    break;
                    
                case 'email':
                    if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = 'Format email tidak valid.';
                    }
                    break;
                    
                case 'min':
                    if (!empty($value) && strlen($value) < (int)$ruleValue) {
                        $errors[] = ucfirst($fieldName) . ' minimal ' . $ruleValue . ' karakter.';
                    }
                    break;
                    
                case 'max':
                    if (!empty($value) && strlen($value) > (int)$ruleValue) {
                        $errors[] = ucfirst($fieldName) . ' maksimal ' . $ruleValue . ' karakter.';
                    }
                    break;
            }
        }
        
        return $errors;
    }
    
    private function sanitizeInput($value, $type) {
        switch ($type) {
            case 'email':
                return filter_var(trim($value), FILTER_SANITIZE_EMAIL);
            case 'textarea':
                return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
            default:
                return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
        }
    }
    
    private function saveContact($data) {
        try {
            // Simulate database save or email sending
            return true;
        } catch (Exception $e) {
            error_log('Contact form error: ' . $e->getMessage());
            return false;
        }
    }
    
    public function addField($name, $config) {
        $this->fields[$name] = $config;
    }
    
    public function removeField($name) {
        if (isset($this->fields[$name])) {
            unset($this->fields[$name]);
        }
    }
    
    public function updateContactInfo($key, $value) {
        if (isset($this->contactInfo[$key])) {
            $this->contactInfo[$key] = $value;
        }
    }
}
?>