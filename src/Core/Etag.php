<?php
namespace App\Core;

class Etag {
    public static function handle(string $body): void {
        $etag = '"' . md5($body) . '"';
        header("ETag: $etag");
        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) &&
            trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
            http_response_code(304);
            exit;
        }
    }
}
