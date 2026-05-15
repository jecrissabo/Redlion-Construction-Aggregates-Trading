<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    const TYPE_DESIGN_PLANNING  = 'Design & Planning';
    const TYPE_OFFICE_BUILDINGS = 'Office Buildings';
    const TYPE_INTERIOR_DESIGN  = 'Interior Design';

    public function index()
    {
        $services = Service::latest()
            ->get()
            ->groupBy('service_type');

        return view('projects.services', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_type'  => ['required', 'string'],
            'service_image' => ['required', 'file'],
        ]);

        $type = $request->service_type;

        if ($type === self::TYPE_INTERIOR_DESIGN) {
            $request->validate([
                'service_image' => [
                    'required',
                    'file',
                    'max:204800', // 200MB
                    'mimetypes:video/mp4,image/jpeg,image/png,image/webp',
                ],
            ]);
        } else {
            $request->validate([
                'service_image' => [
                    'required',
                    'image',
                    'max:2048',
                    'mimes:jpg,jpeg,png,webp',
                ],
            ]);
        }

        $file = $request->file('service_image');

        if (!$file) {
            return back()->withErrors([
                'service_image' => 'No file uploaded.'
            ])->withInput();
        }

        $mime = $file->getMimeType();
        $mediaType = str_starts_with($mime, 'video/') ? 'video' : 'image';

        if ($mediaType === 'video') {
            $tempPath = $file->getRealPath();

            $outputName = 'services/' . uniqid('video_') . '.mp4';
            $outputFullPath = storage_path('app/public/' . $outputName);

            if (!is_dir(dirname($outputFullPath))) {
                mkdir(dirname($outputFullPath), 0777, true);
            }

            // IMPORTANT:
            // Update this if imong ffmpeg path lahi
            $ffmpeg = 'C:\\ffmpeg-2026-03-05-git-74cfcd1c69-essentials_build\\bin\\ffmpeg.exe';

            $command = '"' . $ffmpeg . '"'
                . ' -i ' . escapeshellarg($tempPath)
                . ' -c:v libx264'
                . ' -preset medium'
                . ' -crf 23'
                . ' -pix_fmt yuv420p'
                . ' -movflags +faststart'
                . ' -vf "fps=30,scale=\'min(1280,iw)\':-2"'
                . ' -r 30'
                . ' -g 60'
                . ' -keyint_min 60'
                . ' -sc_threshold 0'
                . ' -c:a aac'
                . ' -b:a 128k'
                . ' -ar 48000'
                . ' -ac 2'
                . ' -y ' . escapeshellarg($outputFullPath)
                . ' 2>&1';

            exec($command, $output, $returnCode);

            if ($returnCode !== 0 || !file_exists($outputFullPath)) {
                return back()->withErrors([
                    'service_image' => 'Video conversion failed: ' . implode("\n", $output)
                ])->withInput();
            }

            $path = $outputName;
        } else {
            $path = $file->store('services', 'public');
        }

        Service::create([
            'service_type' => $type,
            'media'        => $path,
            'media_type'   => $mediaType,
        ]);

        return back()->with('success', 'Service uploaded successfully!');
    }

    public function destroy(Service $service)
    {
        $filePath = $service->media ?? $service->image;

        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }

        $service->delete();

        return back()->with('success', 'Service deleted successfully.');
    }

    public function publicDesignPlanning()
    {
        $services = Service::where('service_type', self::TYPE_DESIGN_PLANNING)
            ->latest()
            ->get();

        return view('services.residential.design', compact('services'));
    }

    public function publicOfficeBuildings()
    {
        $services = Service::where('service_type', self::TYPE_OFFICE_BUILDINGS)
            ->latest()
            ->get();

        return view('services.commercial.office', compact('services'));
    }

    public function publicInteriorDesign()
    {
        $services = Service::where('service_type', self::TYPE_INTERIOR_DESIGN)
            ->latest()
            ->get();

        return view('services.design.interior', compact('services'));
    }
}