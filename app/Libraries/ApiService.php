<?php

namespace App\Libraries;

class ApiService
{
    private string $apiUrl = 'http://localhost:9090/api';

    public function get(string $endpoint, string $token): array
    {
        return $this->request('GET', $endpoint, $token);
    }

    public function post(string $endpoint, string $token, array $payload): array
    {
        return $this->request('POST', $endpoint, $token, $payload);
    }

    public function put(string $endpoint, string $token, array $payload): array
    {
        return $this->request('PUT', $endpoint, $token, $payload);
    }

    public function delete(string $endpoint, string $token): array
    {
        return $this->request('DELETE', $endpoint, $token);
    }

    private function request(
        string $method,
        string $endpoint,
        string $token,
        ?array $payload = null
    ): array {
        $url = $this->apiUrl . '/' . ltrim($endpoint, '/');

        $curl = curl_init($url);

        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15
        ];

        if ($payload !== null) {
            $options[CURLOPT_POSTFIELDS] = json_encode($payload);
        }

        curl_setopt_array($curl, $options);

        $response = curl_exec($curl);
        $httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);

        curl_close($curl);

        if ($response === false) {
            return [
                'success' => false,
                'status' => 0,
                'message' => 'Tidak dapat terhubung ke server API: ' . $curlError,
                'data' => null
            ];
        }

        $data = json_decode($response, true);

        if ($httpStatus < 200 || $httpStatus >= 300) {
            $message = is_array($data)
                ? ($data['message'] ?? $data['error'] ?? 'Permintaan ke API gagal.')
                : 'Permintaan ke API gagal.';

            return [
                'success' => false,
                'status' => $httpStatus,
                'message' => $message,
                'data' => $data
            ];
        }

        return [
            'success' => true,
            'status' => $httpStatus,
            'message' => is_array($data)
                ? ($data['message'] ?? 'Permintaan berhasil.')
                : 'Permintaan berhasil.',
            'data' => $data
        ];
    }
}
