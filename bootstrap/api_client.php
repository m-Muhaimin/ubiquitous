<?php

if (!function_exists('http_request')) {
    function http_request(string $method, string $url, array $options = []) {
        $ch = curl_init();
        $headers = $options['headers'] ?? [];
        $query = $options['query'] ?? [];
        $json = $options['json'] ?? null;
        $form_params = $options['form_params'] ?? null;
        $timeout = $options['timeout'] ?? 30;

        if (!empty($query)) {
            $qs = http_build_query($query);
            $url .= (strpos($url, '?') === false ? '?' : '&') . $qs;
        }

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);

        if (!empty($json)) {
            $payload = json_encode($json);
            $headers[] = 'Content-Type: application/json';
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        } elseif (!empty($form_params)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($form_params));
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        }

        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        $response = curl_exec($ch);
        $errno = curl_errno($ch);
        $error = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errno) {
            return [ 'status' => 0, 'error' => $error, 'body' => null ];
        }

        return [ 'status' => $status, 'error' => null, 'body' => $response ];
    }
}

if (!function_exists('api_request')) {
    function api_request(string $method, string $path, array $opts = []) {
        $base = api_base_url();
        $url = $base . '/' . ltrim($path, '/');
        $headers = $opts['headers'] ?? [];

        if (!empty($_SESSION['access_token'])) {
            $headers[] = 'Authorization: Bearer ' . $_SESSION['access_token'];
        }

        $response = http_request($method, $url, [
            'headers' => $headers,
            'query' => $opts['query'] ?? [],
            'json' => $opts['json'] ?? null,
            'form_params' => $opts['form_params'] ?? null,
            'timeout' => $opts['timeout'] ?? 30,
        ]);

        $decoded = null;
        if (is_string($response['body']) && strlen($response['body'])) {
            $decoded = json_decode($response['body'], true);
        }

        return [ 'status' => $response['status'], 'data' => $decoded, 'raw' => $response['body'], 'error' => $response['error'] ];
    }
}


