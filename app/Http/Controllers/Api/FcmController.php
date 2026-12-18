<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFcmTokenRequest;
use App\Models\FcmToken;

class FcmController extends Controller
{
    public function store(StoreFcmTokenRequest $request)
    {
        FcmToken::updateOrCreate(
            ['user_id' => $request->user()->id, 'token' => $request->validated()['token']],
            ['device_type' => 'web']
        );

        return response()->json(['message' => 'Token saved']);
    }
}
