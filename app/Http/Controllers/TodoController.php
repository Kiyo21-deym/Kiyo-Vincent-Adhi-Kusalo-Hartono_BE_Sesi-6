<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // PHP perlu tahu di mana lokasi class yang dipakai
use App\Models\Todo; // tanpa import, PHP gatau Request dan Todo itu apa

class TodoController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([ // minta divalidasi ws sesuai aturan pengisian apa blm
                                          // klo udah sesuai, data e disimpen di variable $validated
            'title' => 'required|string|max:255', // required artinya gabole kosong
            'description' => 'nullable|string', // nullable arti e bole kosong
            'due_date' => 'nullable|date',
            'priority' => 'required|string|max:255',
        ]);
        $todo = Todo::create($validated);
        // "Todo" nama model e tadi
        // create, function laravel buat insert data ke database

        return response()->json($todo, 201); // balikin data todo yg baru dibuat dlm format json
                                            // 201 itu status code HTTP buat "Created" (berhasil buat data baru)
    }

    public function index()
    {
        $todos = Todo::all(); // ambil semua data todo dari database
        return response()->json ($todos); // balikin data todo dlm format json
    }

    public function update(Request $request, $id)
    {
        $todo = Todo::findOrFail($id); // cari data todo berdasarkan id
                                      // klo ga ketemu, bakal ngasih response 404 Not Found
        // bisa pake find tapi klo ga ketemu ga ngasih response 404 Not Found

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'due_date' => 'sometimes|nullable|date',
            'priority' => 'sometimes|required|string|max:255',
        ]);

        $todo->update($validated); // update data todo dengan data yg sudah divalidasi

        return response()->json($todo); // balikin data todo yg sudah diupdate dlm format json
    }

    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete(); // hapus data todo dari database

        return response()->json(['message' => 'Todo deleted successfully.']);
    }
}

/*
    HTTPS STATUS CODE:
    200 = OK (berhasil)
    201 = Created (berhasil buat data baru) ← Kita pakai ini
    400 = Bad Request (data salah)
    404 = Not Found (data tidak ditemukan)
    500 = Server Error
*/