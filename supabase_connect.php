<?php

function loadEnvFile(string $path): void {
    if (!file_exists($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        if (strpos($line, '=') === false) {
            continue;
        }
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if (!array_key_exists($key, $_ENV)) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

loadEnvFile(__DIR__ . '/.env');

$DATABASE_TYPE = getenv('DATABASE_TYPE') ?: 'mysql';

if ($DATABASE_TYPE === 'supabase') {
    function getSupabaseClient(string $url, string $key): array {
        return [
            'url' => $url,
            'key' => $key,
            'headers' => [
                'apikey' => $key,
                'Authorization' => "Bearer $key",
                'Content-Type' => 'application/json',
                'Prefer' => 'return=representation'
            ]
        ];
    }

    function supabaseRequest(array $client, string $table, string $method = 'GET', ?array $data = null, ?string $id = null): array {
        $url = rtrim($client['url'], '/') . "/rest/v1/$table";
        if ($id) {
            $url .= "?id=eq.$id";
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $client['headers'],
            CURLOPT_CUSTOMREQUEST => $method,
        ]);

        if ($data && in_array($method, ['POST', 'PUT', 'PATCH'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'data' => $httpCode >= 200 && $httpCode < 300 ? json_decode($response, true) : null,
            'error' => $httpCode >= 400 ? json_decode($response, true) : null,
            'http_code' => $httpCode
        ];
    }

    function supabaseSelect(array $client, string $table, ?string $filter = null): array {
        $url = rtrim($client['url'], '/') . "/rest/v1/$table";
        if ($filter) {
            $url .= "?$filter";
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $client['headers'],
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return json_decode($response, true) ?: [];
        }
        return [];
    }

    function supabaseInsert(array $client, string $table, array $data): array {
        return supabaseRequest($client, $table, 'POST', $data);
    }

    function supabaseUpdate(array $client, string $table, array $data, string $eqColumn, string $eqValue): array {
        $url = rtrim($client['url'], '/') . "/rest/v1/$table?$eqColumn=eq.$eqValue";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $client['headers'],
            CURLOPT_CUSTOMREQUEST => 'PATCH',
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ['success' => $httpCode >= 200 && $httpCode < 300, 'http_code' => $httpCode];
    }

    function supabaseDelete(array $client, string $table, string $eqColumn, string $eqValue): array {
        $url = rtrim($client['url'], '/') . "/rest/v1/$table?$eqColumn=eq.$eqValue";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $client['headers'],
            CURLOPT_CUSTOMREQUEST => 'DELETE',
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ['success' => $httpCode >= 200 && $httpCode < 300, 'http_code' => $httpCode];
    }

    $supabase_url = getenv('SUPABASE_URL') ?: '';
    $supabase_key = getenv('SUPABASE_KEY') ?: '';

    $supabase_client = getSupabaseClient($supabase_url, $supabase_key);
    $db_connected = !empty($supabase_url) && !empty($supabase_key);
} else {
    require_once 'db_connect.php';
    $supabase_client = null;
    $supabase_url = '';
    $supabase_key = '';
    $db_connected = $db->isConnected();
}