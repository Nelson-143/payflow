<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class SystemOperationsController extends Controller
{
    public function index()
    {
        $checks = [];
        try { DB::select('select 1'); $checks['Database'] = ['ok', 'Connected']; }
        catch (\Throwable) { $checks['Database'] = ['error', 'Unavailable']; }
        try { Cache::put('payflow_health', now()->timestamp, 10); $checks['Cache'] = ['ok', 'Working']; }
        catch (\Throwable) { $checks['Cache'] = ['error', 'Unavailable']; }
        $checks['Asset pool'] = [is_writable(storage_path('app/public')) ? 'ok' : 'error', is_writable(storage_path('app/public')) ? 'Writable' : 'Not writable'];
        $checks['Storage link'] = [file_exists(public_path('storage')) ? 'ok' : 'warning', file_exists(public_path('storage')) ? 'Present' : 'Run php artisan storage:link'];

        $logFile = storage_path('logs/laravel.log');
        $logs = $this->tail($logFile, 250);
        return view('vendor.backpack.ui.system-operations', compact('checks', 'logs'));
    }

    public function exportAssets()
    {
        abort_unless(class_exists(ZipArchive::class), 503, 'ZIP support is not installed on this server.');
        $name = 'payflow-assets-'.now()->format('Ymd-His').'.zip';
        $path = storage_path('app/backups/'.$name);
        if (!is_dir(dirname($path))) mkdir(dirname($path), 0750, true);
        $zip = new ZipArchive();
        abort_unless($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true, 500);
        $zip->addFromString('manifest.json', json_encode(['product'=>'PayFlow','created_at'=>now()->toIso8601String(),'version'=>1], JSON_PRETTY_PRINT));
        $this->addDirectory($zip, storage_path('app/public'), 'public-disk');
        $this->addDirectory($zip, storage_path('app/attachments'), 'private-disk/attachments');
        foreach (['employees','products','suppliers'] as $folder) $this->addDirectory($zip, public_path("assets/img/{$folder}"), "legacy-public/{$folder}");
        $zip->close();
        return response()->download($path, $name)->deleteFileAfterSend(true);
    }

    public function importAssets(Request $request)
    {
        $request->validate(['archive'=>['required','file','mimes:zip','max:512000']]);
        $zip = new ZipArchive();
        abort_unless($zip->open($request->file('archive')->getRealPath()) === true, 422, 'The backup could not be opened.');
        abort_unless($zip->locateName('manifest.json') !== false, 422, 'This is not a PayFlow asset backup.');
        $manifest = json_decode($zip->getFromName('manifest.json'), true);
        abort_unless(($manifest['product'] ?? null) === 'PayFlow', 422, 'This archive was not created by PayFlow.');
        for ($i=0; $i<$zip->numFiles; $i++) {
            $entry = str_replace('\\', '/', $zip->getNameIndex($i));
            if ($entry === 'manifest.json' || str_ends_with($entry, '/')) continue;
            abort_if(str_contains($entry, '../') || str_starts_with($entry, '/'), 422, 'Unsafe backup entry detected.');
            if (str_starts_with($entry, 'public-disk/')) $target = storage_path('app/public/'.substr($entry, 12));
            elseif (str_starts_with($entry, 'private-disk/')) $target = storage_path('app/'.substr($entry, 13));
            elseif (str_starts_with($entry, 'legacy-public/')) $target = public_path('assets/img/'.substr($entry, 14));
            else continue;
            if (!is_dir(dirname($target))) mkdir(dirname($target), 0755, true);
            $source = $zip->getStream($entry);
            $destination = fopen($target, 'wb');
            abort_unless($source && $destination, 500, 'An asset could not be restored.');
            stream_copy_to_stream($source, $destination);
            fclose($source); fclose($destination);
        }
        $zip->close();
        return back()->with('success', 'Asset backup restored. Existing files were kept unless the backup contained a newer copy with the same path.');
    }

    private function addDirectory(ZipArchive $zip, string $root, string $prefix): void
    {
        if (!is_dir($root)) return;
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) if ($file->isFile()) $zip->addFile($file->getPathname(), $prefix.'/'.str_replace('\\','/',substr($file->getPathname(), strlen($root)+1)));
    }

    private function tail(string $file, int $lines): array
    {
        if (!is_file($file)) return ['No application log has been created yet.'];
        $size = filesize($file); $read = min($size, 524288);
        $handle = fopen($file, 'rb'); fseek($handle, -$read, SEEK_END); $text = fread($handle, $read); fclose($handle);
        return array_slice(preg_split('/\R/', $text), -$lines);
    }
}
