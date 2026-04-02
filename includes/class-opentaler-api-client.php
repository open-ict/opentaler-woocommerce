<?php

if (!defined('ABSPATH')) {
    exit;
}

class OpenTaler_API_Client
{
    private string $merchant_url;
    private string $instance_id;
    private string $api_token;

    public function __construct(string $merchant_url, string $instance_id, string $api_token)
    {
        $this->merchant_url = untrailingslashit($merchant_url);
        $this->instance_id = $instance_id;
        $this->api_token = $api_token;
    }

    private function request(string $method, string $path, ?array $body = null, bool $auth = true): array
    {
        $url = $this->merchant_url . $path;

        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        if ($auth) {
            $headers['Authorization'] = 'Bearer ' . $this->api_token;
        }

        $args = [
            'method' => $method,
            'timeout' => 30,
            'headers' => $headers,
        ];

        if ($body !== null) {
            $args['body'] = wp_json_encode($body);
        }

        $response = wp_remote_request($url, $args);

        if (is_wp_error($response)) {
            throw new Exception($response->get_error_message());
        }

        $code = wp_remote_retrieve_response_code($response);
        $raw = wp_remote_retrieve_body($response);
        $data = json_decode($raw, true);

        if ($code < 200 || $code >= 300) {
            $hint = is_array($data) && isset($data['hint']) ? $data['hint'] : $raw;
            throw new Exception("Taler API error ({$code}): {$hint}");
        }

        return is_array($data) ? $data : [];
    }

    public function health_check(): array
    {
        return $this->request('GET', '/config', null, false);
    }

    public function create_order(array $payload): array
    {
        return $this->request('POST', "/instances/{$this->instance_id}/private/orders", $payload, true);
    }

    public function get_private_order(string $order_id): array
    {
        return $this->request('GET', "/instances/{$this->instance_id}/private/orders/" . rawurlencode($order_id), null, true);
    }

    public function create_refund(string $order_id, array $payload): array
    {
        return $this->request(
            'POST',
            "/instances/{$this->instance_id}/private/orders/" . rawurlencode($order_id) . '/refund',
            $payload,
            true
        );
    }
}
