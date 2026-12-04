<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TestController extends Controller
{
    public function test()
    {
        $smsText = "Ейфорія: нагадуємо ваш запис 03.10.2026, час: 09:00. Чекаємо на вас!";
        if (mb_strlen($smsText, 'UTF-8') > 70) {
            dd(mb_strlen($smsText, 'UTF-8'));
            Log::warning('SMS перевищує 70 символів');
        } else {
            dd(mb_strlen($smsText, 'UTF-8'));
        }
    }
}
