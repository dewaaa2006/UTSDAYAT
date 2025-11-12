<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room; // Import Model Room
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Untuk validasi ENUM

class RoomController extends Controller
{
    /**
     * Tampilkan daftar semua ruangan (Read All).
     * GET /api/rooms
     */
    public function index()
    {
        // Ambil semua data ruangan
        $rooms = Room::all();

        // Kembalikan sebagai respons JSON
        return response()->json([
            'message' => 'Daftar ruangan berhasil diambil',
            'data' => $rooms,
        ]);
    }

    /**
     * Simpan ruangan baru ke database (Create).
     * POST /api/rooms
     */
    public function store(Request $request)
    {
        // Validasi input berdasarkan skema database (ENUM, max length)
        $request->validate([
            'nama_ruangan' => 'required|string|max:100|unique:rooms', // Pastikan nama unik
            'lokasi' => 'required|string|max:150',
            'kapasitas' => 'required|integer|min:1|max:9999',
            // Validasi ENUM: tipe_ruangan
            'tipe_ruangan' => ['required', 'string', Rule::in(['kelas', 'lab', 'meeting'])],
            // Validasi ENUM: status
            'status' => ['required', 'string', Rule::in(['tersedia', 'dipakai', 'perawatan'])],
        ]);

        // Buat dan simpan data ruangan
        $room = Room::create($request->all());

        // Kembalikan respons berhasil (Status 201 Created)
        return response()->json([
            'message' => 'Ruangan berhasil ditambahkan',
            'data' => $room,
        ], 201);
    }

    /**
     * Tampilkan detail ruangan tertentu (Read One).
     * GET /api/rooms/{id}
     */
    public function show(string $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json(['message' => 'Ruangan tidak ditemukan'], 404);
        }

        return response()->json(['data' => $room]);
    }

    /**
     * Update data ruangan tertentu.
     * PATCH /api/rooms/{id}
     */
    public function update(Request $request, string $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json(['message' => 'Ruangan tidak ditemukan'], 404);
        }

        // Validasi input untuk update (gunakan 'sometimes' agar field tidak wajib diisi semua)
        $request->validate([
            'nama_ruangan' => 'sometimes|required|string|max:100|unique:rooms,nama_ruangan,' . $id,
            'lokasi' => 'sometimes|required|string|max:150',
            'kapasitas' => 'sometimes|required|integer|min:1|max:9999',
            'tipe_ruangan' => ['sometimes', 'required', 'string', Rule::in(['kelas', 'lab', 'meeting'])],
            'status' => ['sometimes', 'required', 'string', Rule::in(['tersedia', 'dipakai', 'perawatan'])],
        ]);

        $room->update($request->all());

        return response()->json([
            'message' => 'Ruangan berhasil diperbarui',
            'data' => $room,
        ]);
    }

    /**
     * Hapus ruangan tertentu.
     * DELETE /api/rooms/{id}
     */
    public function destroy(string $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json(['message' => 'Ruangan tidak ditemukan'], 404);
        }

        $room->delete();

        return response()->json(['message' => 'Ruangan berhasil dihapus']);
    }
}