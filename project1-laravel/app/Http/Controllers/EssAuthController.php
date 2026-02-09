<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class EssAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.ess-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nrp' => 'required',
            'password' => 'required',
        ]);

        $api_url = 'https://ess.hasnurgroup.com/api/login-ess';
        $client_id = 'lms-hasnur';
        $client_secret = 'fgzmrfdqfNUTh0TUp69xw73MJalwOfL5';

        $response = Http::timeout(10)->post($api_url, [
            'nrp' => $request->nrp,
            'password' => $request->password,
            'client_id' => $client_id,
            'client_secret' => $client_secret,
        ]);

        $body = $response->json();

        if (!$body || empty($body['status'])) {
            return back()->with('error', 'NRP atau password salah, silakan cek kembali.');
        }

        // Ambil data user info (pakai JSON body & header sesuai dokumentasi)
        $userInfoResponse = Http::timeout(10)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post('https://ess.hasnurgroup.com/api/external/v1/userinfo', [
                'username' => $request->nrp,
                'client_id' => $client_id,
                'client_secret' => $client_secret,
                'grant_type' => 'nrp',
            ]);
        $userInfoArr = $userInfoResponse->json();
        $userInfo = isset($userInfoArr['data']) ? $userInfoArr['data'] : null;

        // Debug: tampilkan data userInfo jika gagal
        if (!$userInfo || empty($userInfo['email_kantor']) || empty($userInfo['nama'])) {
            return back()->with('error', 'NRP tidak terdaftar di ESS atau data user tidak lengkap!');
        }

        // Simpan atau update user lokal

        $user = User::where('email', $userInfo['email_kantor'])->first();
        $data = [
            'nrp' => $userInfo['nrp'] ?? null,
            'name' => $userInfo['nama'] ?? null,
            'posisi' => $userInfo['posisi'] ?? null,
            'pangkat' => $userInfo['pangkat'] ?? null,
            'sbu' => $userInfo['sbu'] ?? null,
            'lokasi_kerja' => $userInfo['lokasi_kerja'] ?? null,
            'tgl_lahir' => $userInfo['tgl_lahir'] ?? null,
            'join_date' => $userInfo['join_date'] ?? null,
            'entitas' => $userInfo['entitas'] ?? null,
            'email' => $userInfo['email_kantor'] ?? null,
            'no_handphone' => $userInfo['no_handphone'] ?? null,
            'password' => Hash::make($request->password),
        ];
        if ($user) {
            // Update semua field kecuali role
            foreach ($data as $key => $val) {
                $user->$key = $val;
            }
            $user->save();
        } else {
            $data['role'] = 'user';
            $user = User::create($data);
        }

        Auth::login($user);

        return redirect()->intended('/homepage');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
