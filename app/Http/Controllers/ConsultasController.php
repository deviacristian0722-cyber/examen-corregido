<?php

namespace App\Http\Controllers;

use App\Models\Soldier;

class ConsultasController extends Controller
{
    public function index()
    {
        $soldiers = Soldier::with([
            'armyCorp',
            'quarter',
            'company',
            'services'
        ])->get();

        return $soldiers;
    }
}