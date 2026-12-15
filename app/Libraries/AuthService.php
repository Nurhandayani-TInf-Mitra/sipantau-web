<?php

namespace App\Libraries;

class AuthService
{
    private string $apiUrl = 'http://localhost:9090/api';

    public function login(string $username, string $password): array
    {
        $url = $this->apiUrl . '/auth/login';

        $payload = [
            'username' => $username,
            'password' => $password
        ];

        $curl = curl_init($url);

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15
        ]);

        $response = curl_exec($curl);
        $httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);

        curl_close($curl);

        // Periksa apakah koneksi ke API gagal
        if ($response === false) {
            return [
                'success' => false,
                'status' => 0,
                'message' => 'Tidak dapat terhubung ke server API: ' . $curlError
            ];
        }

        // Ubah respons JSON menjadi array PHP
        $data = json_decode($response, true);

        // Jika status HTTP bukan 200, tangani sebagai kegagalan login
        if ($httpStatus !== 200) {

            $message = is_array($data)
                ? ($data['message'] ?? $data['error'] ?? null)
                : null;

            // Pesan cadangan berdasarkan status HTTP
            if (empty($message)) {
                switch ($httpStatus) {
                    case 400:
                        $message = 'Permintaan login tidak valid.';
                        break;

                    case 401:
                        $message = 'Username atau password salah.';
                        break;

                    case 403:
                        $message = 'Akses ditolak oleh server.';
                        break;

                    case 404:
                        $message = 'Endpoint login API tidak ditemukan.';
                        break;

                    default:
                        $message = 'Login gagal. Status API: ' . $httpStatus;
                        break;
                }
            }

            return [
                'success' => false,
                'status' => $httpStatus,
                'message' => $message
            ];
        }

        // Pastikan respons login berhasil memiliki format JSON
        if (!is_array($data)) {
            return [
                'success' => false,
                'status' => $httpStatus,
                'message' => 'Format respons login dari API tidak valid.'
            ];
        }

        return [
            'success' => true,
            'status' => $httpStatus,
            'data' => $data
        ];
    }
}
