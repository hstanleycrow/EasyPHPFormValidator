<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class UrlRule implements RuleInterface
{
    protected string $errorMessage = ':attribute must be a valid URL.';

    public function passes(mixed $value, array $data = []): bool
    {
        return is_string($value) && $this->validateUrl($value);
    }

    public function message(string $attribute): string
    {
        return str_replace(':attribute', $attribute, $this->errorMessage);
    }

    private function validateUrl(string $url): bool
    {
        $url = filter_var($url, FILTER_SANITIZE_URL);

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (!in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if ($host === null || $host === false || !preg_match('/^[a-z0-9\-.]+$/i', $host)) {
            return false;
        }

        $port = parse_url($url, PHP_URL_PORT);
        if ($port !== null && !preg_match('/^[0-9]+$/', (string) $port)) {
            return false;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if ($path !== null && $path !== '' && !preg_match('/^[a-z0-9\-.\/?]+$/i', $path)) {
            return false;
        }

        $query = parse_url($url, PHP_URL_QUERY);
        if ($query !== null && !preg_match('/^[a-z0-9\-.?&]+$/i', $query)) {
            return false;
        }

        return true;
    }
}
