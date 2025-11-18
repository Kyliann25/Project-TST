<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = [
            ["id" => 1, "nama" => "Laptop", "harga" => 15000000],
            ["id" => 2, "nama" => "Mouse", "harga" => 150000],
            ["id" => 3, "nama" => "Keyboard", "harga" => 300000]
        ];

        return response()->json($barang);
    }

    public function show($id)
    {
        $barang = [
            1 => ["id" => 1, "nama" => "Laptop", "harga" => 15000000],
            2 => ["id" => 2, "nama" => "Mouse", "harga" => 150000],
            3 => ["id" => 3, "nama" => "Keyboard", "harga" => 300000]
        ];

        if (!isset($barang[$id])) {
            return response()->json(["error" => "Barang tidak ditemukan"], 404);
        }

        return response()->json($barang[$id]);
    }

    public function store(Request $request)
    {
        // Dummy response saja
        $dataBaru = [
            "id" => rand(4, 100),
            "nama" => $request->nama,
            "harga" => $request->harga
        ];

        return response()->json([
            "message" => "Barang berhasil ditambahkan",
            "data" => $dataBaru
        ]);
    }

    public function update(Request $request, $id)
    {
        $dataUpdate = [
            "id" => $id,
            "nama" => $request->nama ?? "NamaBarangUpdate",
            "harga" => $request->harga ?? 999999
        ];

        return response()->json([
            "message" => "Barang berhasil diperbarui",
            "data" => $dataUpdate
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            "message" => "Barang dengan ID $id berhasil dihapus"
        ]);
    }

    public function cariNama($nama)
{
    $barang = [
        1 => ["id" => 1, "nama" => "Laptop", "harga" => 15000000],
        2 => ["id" => 2, "nama" => "Mouse", "harga" => 150000],
        3 => ["id" => 3, "nama" => "Keyboard", "harga" => 300000]
    ];

    foreach ($barang as $item) {
        if (strtolower($item['nama']) == strtolower($nama)) {
            return response()->json($item);
        }
    }

    return response()->json(["error" => "Barang tidak ditemukan"], 404);
    }

}
