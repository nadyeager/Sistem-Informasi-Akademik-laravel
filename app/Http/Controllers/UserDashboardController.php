<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Nilai;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\MataKuliah;

class UserDashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        $nilai = $mahasiswa->nilai()->with('mataKuliah')->get();

        return view('user.dashboard', compact('mahasiswa', 'nilai'));
    }
}
