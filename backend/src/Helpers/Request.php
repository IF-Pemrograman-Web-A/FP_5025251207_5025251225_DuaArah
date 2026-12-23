<?php
declare(strict_types=1);

final class Request
{
    public function __construct(
        public readonly string $method, //Metode HTTP (GET, POST, PATCH, dll.)
        public readonly string $path, //Path URL saja, misal "/api/auth/login"
        public readonly array $query, // Parameter query dari URL ($_GET)
    ) {}

    public static function fromGlobals(): self
    {
        return new self(
            strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'), //ubah ke huruf besar, default GET kalau ga ada
            parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/',
            $_GET,
        );
    }

    public function body(): array
    {
        if ($_POST !== []) {
            return $_POST;
        }
        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') {
            return [];
        }
        $body = json_decode($raw, true);
        if (!is_array($body)) {
            throw new HttpError('Format JSON tidak valid.', 400);
        }
        return $body;
    }
}
