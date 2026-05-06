<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\KuesionerResult;
use App\Models\Rating;

class KuesionerController extends Controller
{
    public function index()
    {
        return view('kuesioner');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'ei' => 'required|in:E,I',
            'sn' => 'required|in:S,N',
            'tf' => 'required|in:T,F',
            'jp' => 'required|in:J,P',
        ]);

        $mbti = $request->ei . $request->sn . $request->tf . $request->jp;

        // Simpan hasil kuesioner
        KuesionerResult::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'mbti_type'  => $mbti,
                'dimensi_ei' => $request->ei,
                'dimensi_sn' => $request->sn,
                'dimensi_tf' => $request->tf,
                'dimensi_jp' => $request->jp,
            ]
        );

        // Hit FastAPI
        try {
            $response = Http::timeout(10)->post('http://127.0.0.1:8001/rekomendasi', [
                'mbti_type' => $mbti,
                'top_k'     => 3,
            ]);

            $data = $response->json();
        } catch (\Exception $e) {
            return redirect()->route('kuesioner')->with('error', 'Server AI tidak dapat dijangkau. Pastikan FastAPI berjalan.');
        }

        // Simpan Top-3 ke ratings
        if (!empty($data['rekomendasi'])) {
            foreach ($data['rekomendasi'] as $item) {
                Rating::create([
                    'user_id'   => auth()->id(),
                    'mbti_type' => $mbti,
                    'jurusan'   => $item['jurusan'],
                    'rating'    => $item['skor'] ?? $item['rata_rata_rating'] ?? 0,
                ]);
            }
        }

        // Simpan ke session lalu redirect ke hasil
        session(['hasil_rekomendasi' => $data, 'mbti_selected' => $mbti]);

        return redirect()->route('hasil');
    }
}