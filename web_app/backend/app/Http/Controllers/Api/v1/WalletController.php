<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;

class WalletController extends Controller
{
    public function manifest()
    {
        return response()->json([
            'url' => config('app.url'),
            'name' => config('app.name'),
            'iconUrl' => config('app.url') . '/wallet/manifest/icon.png'
        ], 200);
    }
}
