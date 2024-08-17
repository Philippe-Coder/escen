<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TrajetController extends Controller
{
    public function store(Request $request)
    {
        $validator = validator($request ->all(),[
           'departure' => ['required'],
           'departure_time' => ['required'],
           'places' => ['required'],
           'departure' => ['required'],
           'activity_id'=> ['required'],
        ]);

    }
}
