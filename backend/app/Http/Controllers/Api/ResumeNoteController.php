<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResumeNoteController extends Controller
{
    public function store(Request $request, int $task): JsonResponse
    {
        return DB::transaction(function () use ($request, $task) {
            // A concurrent status change must wait until the note is saved.
            $item = $request->user()->tasks()->lockForUpdate()->findOrFail($task);

            if ($item->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'status' => 'Catatan hanya bisa ditulis saat tugas sedang dikerjakan.',
                ]);
            }

            $input = $request->validate(['body' => ['required', 'string', 'max:160']]);
            $note = $item->resumeNote()->updateOrCreate([], $input);

            return response()->json(['data' => $note], $note->wasRecentlyCreated ? 201 : 200);
        });
    }

    public function destroy(Request $request, int $task): Response
    {
        $request->user()->tasks()->findOrFail($task)->resumeNote()->delete();

        return response()->noContent();
    }
}
