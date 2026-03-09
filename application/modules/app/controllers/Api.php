<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load Model Utama Aplikasi
        $this->load->model('m_app');
    }

    // Endpoint: base_url/app/api/login
    public function login()
    {
        // 1. Ambil Data dari Android (POST)
        $username = $this->input->post('u');
        $password = $this->input->post('p');

        // Validasi input kosong
        if (empty($username) || empty($password)) {
            $this->output_json(['status' => false, 'message' => 'Username dan Password wajib diisi'], 400);
            return;
        }

        // 2. TEKNIK BYPASS (Memanipulasi Syarat M_app.php)
        // M_app butuh $_POST['t'] (token waktu) dan $_POST['c'] (captcha)
        // Kita suntikkan nilai palsu agar lolos validasi

        $bypass_code = 'ANDROID_LOGIN'; // Kode bebas
        
        // Set session captcha agar cocok dengan input
        $this->session->set_userdata('captchaword', $bypass_code);

        // Manipulasi variable $_POST global agar dibaca oleh M_app
        $_POST['u'] = $username;
        $_POST['p'] = $password;
        $_POST['c'] = $bypass_code;        // Samakan dengan session
        $_POST['t'] = md5(date('YmdH'));   // Samakan dengan logika token tanggal

        // 3. Panggil Fungsi Login Asli
        // Fungsi ini akan mengembalikan angka (1, 0, -1, dll)
        $result_code = $this->m_app->login();

        // 4. Proses Hasil Login
        if ($result_code == 1) {
            // Login Berhasil!
            // Ambil data session yang baru saja diset oleh m_app->login()
            $user_id = $this->session->userdata('user_id');
            $role_tp = $this->session->userdata('role_tp');
            $role_nm = $this->session->userdata('role_nm');
            
            // Tentukan nama berdasarkan role (sesuai logic M_app)
            $nama_lengkap = '';
            if ($role_tp == '01') {
                $nama_lengkap = $this->session->userdata('pegawai_nm');
            } elseif ($role_tp == '02') {
                $nama_lengkap = $this->session->userdata('magang_nm');
            } else {
                $nama_lengkap = $this->session->userdata('user_nm');
            }

            $response = [
                'status' => true,
                'message' => 'Login Berhasil',
                'data' => [
                    'user_id' => $user_id,
                    'nama_lengkap' => $nama_lengkap,
                    'role_tp' => $role_tp, // 01=Pegawai, 02=Magang
                    'jabatan' => $role_nm
                ]
            ];
            $this->output_json($response, 200);

        } else {
            // Login Gagal, terjemahkan kode error dari M_app
            $pesan = 'Login Gagal';
            switch ($result_code) {
                case 0:  $pesan = 'Kata sandi salah'; break;
                case -1: $pesan = 'Akun tidak aktif'; break;
                case -2: $pesan = 'Pengguna tidak ditemukan'; break;
                case -3: $pesan = 'Token kadaluarsa (Cek Jam Server)'; break; // Harusnya tidak terjadi karena kita inject
                case -5: $pesan = 'Captcha salah'; break; // Harusnya tidak terjadi karena kita inject
            }

            $this->output_json(['status' => false, 'message' => $pesan], 401);
        }
    }

    // Helper untuk output JSON
    private function output_json($data, $code = 200)
    {
        $this->output
            ->set_status_header($code)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}