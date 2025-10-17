<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class GenerateImageTest extends TestCase
{
    public function test_generate_image_endpoint_returns_url()
    {
        // Fake HF API to return base64 image string
        $sampleBase64 = base64_encode('PNGDATA');
        Http::fake([
            '*' => Http::response([ $sampleBase64 ], 200, ['Content-Type' => 'application/json'])
        ]);

        Storage::fake('local');

        $response = $this->postJson('/api/generate-image', [
            'prompt' => 'A test image of a sunset',
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure(['url']);

        $this->assertStringContainsString('generations/', $response->json('url'));
    }
}
