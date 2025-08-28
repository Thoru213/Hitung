<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HitungController extends Controller
{
    public function index()
    {
        return view('hitung'); // nanti kita buat file hitung.blade.php
    }

    public function hitung(Request $request)
    {
        $hasil = 0;
        if ($request->operator == '+') {
            $hasil = $request->nilai1 + $request->nilai2;
        } elseif ($request->operator == '-') {
            $hasil = $request->nilai1 - $request->nilai2;
        } elseif ($request->operator == '*') {
            $hasil = $request->nilai1 * $request->nilai2;
        } elseif ($request->operator == '/') {
            $hasil = $request->nilai2 != 0 ? $request->nilai1 / $request->nilai2 : 'Error: Pembagi 0';
        }

        return view('hitung', compact('hasil'));
    }

    public function proses(Request $request)
    {
        $namaVariabel = $request->input('nama_variabel', []); // array nama variabel
        $operator = $request->input('operator', []);          // array operator
        $nilai = $request->input('nilai', []);                // array nilai

        $hasil = null;
        $rumus = "";

        foreach ($nilai as $i => $val) {
            $op = $operator[$i];
            $varName = $namaVariabel[$i] ?? "var" . ($i+1);

            if ($i == 0) {
                // nilai pertama langsung jadi base
                $hasil = floatval($val);
                $rumus .= "{$varName} ({$val})";
            } else {
                // selanjutnya dihitung sesuai operator
                switch ($op) {
                    case '+':
                        $hasil += floatval($val);
                        $rumus .= " + {$varName} ({$val})";
                        break;
                    case '-':
                        $hasil -= floatval($val);
                        $rumus .= " - {$varName} ({$val})";
                        break;
                    case '*':
                        $hasil *= floatval($val);
                        $rumus .= " * {$varName} ({$val})";
                        break;
                    case '/':
                        if (floatval($val) != 0) {
                            $hasil /= floatval($val);
                            $rumus .= " / {$varName} ({$val})";
                        } else {
                            return back()->with('error', 'Pembagian dengan 0 tidak diperbolehkan!');
                        }
                        break;
                }
            }
        }

        return view('hitung', [
            'hasil' => $hasil,
            'rumus' => $rumus
        ]);
    }
}
