<?php

declare(strict_types=1);

namespace NexMailPro\Laravel;

use NexMailPro\PhpSdk\Client;
use NexMailPro\PhpSdk\Http\TransportInterface;

final class NexMailProManager
{
    /**
     * @var array<string, mixed>
     */
    private array $config;

    private ?Client $client;

    private ?TransportInterface $transport;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [], ?Client $client = null, ?TransportInterface $transport = null)
    {
        $this->config = $config;
        $this->client = $client;
        $this->transport = $transport;
    }

    /**
     * @return array<string, mixed>
     */
    public function verifyEmail(string $email, array $payload = []): array
    {
        return $this->client()->verifyEmail($email, $payload);
    }

    public function client(): Client
    {
        if ($this->client instanceof Client) {
            return $this->client;
        }

        $this->client = new Client(
            apiKey: $this->apiKey(),
            baseUrl: $this->normalizedBaseUrl(),
            timeout: $this->timeout(),
            transport: $this->transport,
            headers: $this->headers(),
        );

        return $this->client;
    }

    public function swapClient(Client $client): self
    {
        $this->client = $client;

        return $this;
    }

    public function apiKey(): ?string
    {
        $apiKey = $this->config['api_key'] ?? null;

        if (! is_string($apiKey)) {
            return null;
        }

        $apiKey = trim($apiKey);

        return $apiKey !== '' ? $apiKey : null;
    }

    public function baseUrl(): string
    {
        $baseUrl = $this->config['base_url'] ?? Client::DEFAULT_BASE_URL;

        return is_string($baseUrl) && trim($baseUrl) !== ''
            ? trim($baseUrl)
            : Client::DEFAULT_BASE_URL;
    }

    public function normalizedBaseUrl(): string
    {
        $baseUrl = rtrim($this->baseUrl(), '/');

        foreach (['/api/v1/verify/email', '/api/v1'] as $suffix) {
            if (str_ends_with($baseUrl, $suffix)) {
                $baseUrl = substr($baseUrl, 0, -strlen($suffix));
                break;
            }
        }

        return $baseUrl !== '' ? $baseUrl : Client::DEFAULT_BASE_URL;
    }

    public function timeout(): int
    {
        $timeout = (int) ($this->config['timeout'] ?? 15);

        return max(1, $timeout);
    }

    /**
     * @return array<string, string>
     */
    public function headers(): array
    {
        $headers = $this->config['headers'] ?? [];

        if (! is_array($headers)) {
            return [];
        }

        $normalized = [];

        foreach ($headers as $name => $value) {
            if (! is_string($name) || ! is_scalar($value)) {
                continue;
            }

            $normalized[$name] = (string) $value;
        }

        return $normalized;
    }
}
