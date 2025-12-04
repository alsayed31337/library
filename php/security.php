<?php
$current_file_directory = __DIR__;
require_once("$current_file_directory/cryptography.php");

final class jwt
{
    private string $key;

    public function __construct(string $key) {
        $this->key = $key;
    }

    // 60 * 60 * 24 * 30 = 2592000 seconds
    public function encryption(array $payload, int $expire_time = 2592000): string {
        $algorithm = "HS256"; // https://datatracker.ietf.org/doc/html/rfc7518#section-3
        $header = ['typ' => 'JWT', 'alg' => $algorithm];
        $payload["exp"] = strtotime('now') + $expire_time;
        $part_one = base64_url_encode($header).'.'.base64_url_encode($payload);
        $part_two = base64_url_encode($this->sign($part_one));
        return $part_one.'.'.$part_two;
    }

    private function sign(string $payload, string $algorithm="HS256"): string {
        return hash_hmac($algorithm, $payload, $this->key, true);
    }

    private function validation(string $token): bool {
        $parts = explode('.', $token);
        
        if ($parts === false || count($parts) != 3) return false;
        
        $part_one = base64_url_decode($parts[0]);
        if ($part_one['typ'] != 'JWT') return false;
        if ($part_one['alg'] != 'HS256') return false;

        $part_two = base64_url_decode($parts[1]);
        if (strtotime('now') >= $part_two['exp']) return false;

        $part_three = base64_url_decode($parts[2]);
        if ($part_three != $this->sign($parts[0].'.'.$parts[1])) return false;

        return true;
    }

    public function decryption(string $token): bool | array {
        if ($this->validation($token)) {
            return base64_url_decode(explode('.', $token)[1]);
        }
        return false;
    }
}