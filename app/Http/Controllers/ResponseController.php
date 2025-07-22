<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ResponseController extends Controller
{
    public function response(): Response
    {
        return response('Hello Response');
    }

    public function header(): Response
    {
        $body = [
            'firstName' => 'Alfian',
            'lastName' => 'Yulianto'
        ];

        return response(json_encode($body), 200)
            ->header('Content-Type', 'application/json')
            ->withHeaders([
                'Author' => 'AY Blog',
                'App' => 'Belajar Laravel'
            ]);
    }

    public function responseView(Request $request): Response
    {
        return response()->view('hello', [
            'name' => 'Alfian Yulianto'
        ]);
    }

    public function responseJson(Request $request): JsonResponse
    {
        $body = [
            'firstName' => 'Alfian',
            'lastName' => 'Yulianto'
        ];

        return response()->json($body);
    }

    public function responseFile(): BinaryFileResponse
    {
        return response()->file(storage_path('app/public/pictures/profile.png'));
    }

    public function responseDownload(): BinaryFileResponse
    {
        return response()->download(storage_path('app/public/pictures/profile.png'));
    }
}
