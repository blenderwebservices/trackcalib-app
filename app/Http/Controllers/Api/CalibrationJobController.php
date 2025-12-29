<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CalibrationJob;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class CalibrationJobController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = CalibrationJob::with(['equipment', 'technician']);

        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        $perPage = (int) $request->query('per_page', 15);

        $jobs = $query->orderBy('scheduled_at', 'desc')->paginate($perPage);

        return response()->json($jobs);
    }

    public function show(int $id): JsonResponse
    {
        $job = CalibrationJob::with(['equipment', 'technician'])->findOrFail($id);

        return response()->json($job);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|string|in:scheduled,in_progress,completed,cancelled',
        ]);

        $job = CalibrationJob::findOrFail($id);
        $job->status = $request->input('status');
        if ($request->input('status') === 'completed' && !$job->completed_at) {
            $job->completed_at = now();
        }
        $job->save();

        return response()->json($job);
    }

    public function uploadCertificate(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $job = CalibrationJob::findOrFail($id);

        $path = $request->file('certificate')->store('certificates', 'public');

        $job->certificate_path = $path;
        $job->save();

        return response()->json(['path' => $path, 'job' => $job]);
    }
}
