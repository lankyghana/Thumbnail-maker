<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ImageGenerators\HuggingFaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageGenerationController extends Controller
{
    public function generate(Request $request, HuggingFaceService $hf)
    {
        $request->validate([
            'prompt' => ['required', 'string', 'max:1000'],
            'model' => ['nullable', 'string'],
        ]);

        $model = $request->input('model') ?? 'stabilityai/stable-diffusion-2';
        $prompt = $request->input('prompt');

        // allow injecting model via constructor param by resolving a new instance if model differs
        if ($model !== $hf->model) {
            $hf = new HuggingFaceService($model);
        }

        $imageData = $hf->generate($prompt);

        // store to storage disk (local by default or s3 if configured)
        $filename = 'generations/' . Str::random(16) . '.png';
        Storage::disk(config('filesystems.default'))->put($filename, $imageData);

        $url = Storage::disk(config('filesystems.default'))->url($filename);

        return response()->json(['url' => $url], 201);
    }
}
