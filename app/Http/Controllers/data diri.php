<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataDiriController extends Controller
{
    public function index()
    {
        $data = [
            'nama' => 'Rizky Ramadhan',
            'email' => 'rizkyrama6765@gmial.com',
            'umur' => '20 tahun'
        ];

        return view('data-diri', $data);
    }
}
