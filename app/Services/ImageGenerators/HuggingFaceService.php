<?php

namespace App\Services\ImageGenerators;

use Illuminate\Support\Facades\Http;

class HuggingFaceService
{
    protected string $baseUrl = 'https://api-inference.huggingface.co/models/';

    public function __construct(protected string $model = 'stabilityai/stable-diffusion-2')
    {
    }

    /**
     * Generate an image from prompt using Hugging Face Inference API.
     * Returns binary image data (PNG/JPEG) or throws an exception.
     */
    public function generate(string $prompt, array $options = []): string
    {
        $token = env('HUGGINGFACE_API_TOKEN');

        if (empty($token)) {
            throw new \RuntimeException('Hugging Face API token not configured (HUGGINGFACE_API_TOKEN).');
        }

        $response = Http::withToken($token)
            ->accept('application/json')
            ->timeout(60)
            ->post($this->baseUrl . $this->model, array_merge([
                'inputs' => $prompt,
                'options' => [
                    'wait_for_model' => true,
                ],
            ], $options));

        if (! $response->successful()) {
            throw new \RuntimeException('Hugging Face API error: ' . $response->body());
        }

        // Many image models return a JSON with base64 images or direct bytes depending on model.
        // If the response JSON contains 'generated_images' or an array, handle it.

        $contentType = $response->header('Content-Type', 'application/json');
        $body = $response->body();

        if (str_starts_with($contentType, 'application/json')) {
            $json = $response->json();
            // Some HF endpoints return array of base64 images
            if (is_array($json) && isset($json[0]['generated_image'])) {
                return base64_decode($json[0]['generated_image']);
            }

            // Some community models return base64 string directly
            if (is_array($json) && isset($json[0]) && is_string($json[0])) {
                return base64_decode($json[0]);
            }

            // If the model returns bytes in json->data
            if (isset($json['data']) && is_array($json['data']) && isset($json['data'][0]['b64_json'])) {
                return base64_decode($json['data'][0]['b64_json']);
            }

            throw new \RuntimeException('Unexpected Hugging Face JSON response: ' . json_encode(array_keys($json)));
        }

        // Otherwise return raw bytes
        return $body;
    }
}
