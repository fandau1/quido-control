<?php

namespace App\Http\Controllers;

use App\Services\QuidoService;
use Illuminate\Routing\Controller;

class QuidoController extends Controller
{
    public function fresh(QuidoService $quido)
    {
        return response(
            $quido->fresh(),
            200
        )->header('Content-Type', 'application/xml');
    }
}
