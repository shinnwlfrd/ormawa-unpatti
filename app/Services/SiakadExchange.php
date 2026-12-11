<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SiakadExchange
{
    public function findStudent(string $nim): array
    {
        return $this->request('student_path', ['nim' => $nim], false);
    }

    public function send(array $payload): array
    {
        return $this->request('outbound_path', $payload, true);
    }

    private function request(string $endpoint, array $data, bool $post): array
    {
        $baseUrl = rtrim((string) config('siakad_exchange.base_url'), '/');
        $path = (string) config("siakad_exchange.$endpoint");

        if (! config('siakad_exchange.enabled') || ! filter_var($baseUrl, FILTER_VALIDATE_URL)
            || ! preg_match('#^https?://#i', $baseUrl) || ! str_starts_with($path, '/')
            || str_starts_with($path, '//')) {
            throw new RuntimeException('Integrasi SIAKAD tidak aktif atau belum dikonfigurasi.');
        }

        $request = Http::acceptJson()->timeout(15);
        if ($token = config('siakad_exchange.api_key')) {
            $request = $request->withToken($token);
        }

        $response = $post ? $request->post($baseUrl.$path, $data) : $request->get($baseUrl.$path, $data);

        return $response->throw()->json() ?? [];
    }
}
