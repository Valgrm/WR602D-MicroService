<?php

namespace App\HttpClient;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class MailerApiHttpClient
{
    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly string $mailerAppUrl,
        private readonly string $mailerApiHeader,
        private readonly string $mailerApiKey,
    ) {
    }

    public function sendMail(array $data): string
    {
        $response = $this->client->request('POST', $this->mailerAppUrl . 'send-mail', [
            'headers' => [
                'Content-Type' => 'application/json',
                $this->mailerApiHeader => $this->mailerApiKey,
            ],
            'body' => json_encode($data),
        ]);

        return $response->getContent();
    }
}
