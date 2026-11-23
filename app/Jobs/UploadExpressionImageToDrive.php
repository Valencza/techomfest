<?php

namespace App\Jobs;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UploadExpressionImageToDrive implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 10;

    public function __construct(
        public ?string $modelClass,
        public ?int $modelId,
        public string $tempPath,
        public string $expression,
        public string $namaFile,
        public string $baseNamePrefix,
        public ?int $attempt = null,
    ) {}

    public function handle(): void
    {
        if (!Storage::disk('local')->exists($this->tempPath)) {
            Log::warning('UploadExpressionImageToDrive: temp file hilang', [
                'model' => $this->modelClass,
                'model_id' => $this->modelId,
                'path' => $this->tempPath,
            ]);

            throw new \RuntimeException(
                "Temporary image file tidak ditemukan: {$this->tempPath}"
            );
        }

        $setting = \App\Models\CameraStorage::current();
        $drive = $this->getGoogleDrive($setting);

        $folderId = $setting->folderMap()[strtolower($this->expression)] ?? $setting->folder_default;

        $attemptLabel = match ($this->attempt) {
            1 => 'Pre-test',
            2 => 'Post-test',
            default => null,
        };

        $yearMonth = now()->format('Ymd');

        $baseName = $attemptLabel
            ? sprintf(
                '%s_%s_%s_%s',
                $this->baseNamePrefix,
                $attemptLabel,
                $this->namaFile,
                $yearMonth
            )
            : sprintf(
                '%s_%s_%s',
                $this->baseNamePrefix,
                $this->namaFile,
                $yearMonth
            );

        $existing = $drive->files->listFiles([
            'q' => "'{$folderId}' in parents and name contains '{$baseName}' and trashed = false",
            'fields' => 'files(name)',
        ]);

        $existingNames = collect($existing->getFiles())->pluck('name')->toArray();

        $filename = $baseName . '.jpg';

        if (in_array($filename, $existingNames)) {
            $i = 1;

            do {
                $candidate = sprintf('%s_%d.jpg', $baseName, $i);
                $i++;
            } while (in_array($candidate, $existingNames));

            $filename = $candidate;
        }

        $fileMetadata = new DriveFile([
            'name'    => $filename,
            'parents' => [$folderId],
        ]);

        $content = Storage::disk('local')->get($this->tempPath);

        $file = $drive->files->create(
            $fileMetadata,
            [
                'data'       => $content,
                'mimeType'   => 'image/jpeg',
                'uploadType' => 'multipart',
                'fields'     => 'id',
            ]
        );

        $imageUrl = "https://drive.google.com/file/d/" . $file->id . "/view";

        if ($this->modelClass && $this->modelId) {
            $this->modelClass::whereKey($this->modelId)->update([
                'image_url' => $imageUrl,
            ]);
        }

        Storage::disk('local')->delete($this->tempPath);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error(__('camera-setup.upload expression failed'), [
            'model' => $this->modelClass,
            'model_id' => $this->modelId,
            'error' => $exception->getMessage(),
        ]);
    }

    private function getGoogleDrive(\App\Models\CameraStorage $setting): Drive
    {
        if (!$setting->refresh_token) {
            throw new \RuntimeException(
                __('camera-setup.google drive not connected')
            );
        }

        $client = new Client();

        $client->setClientId($setting->client_id);
        $client->setClientSecret($setting->client_secret);
        $client->setRedirectUri($setting->redirect_uri);

        $token = $client->fetchAccessTokenWithRefreshToken($setting->refresh_token);

        if (isset($token['error'])) {
            throw new \RuntimeException(
                __('camera-setup.google oauth failed', [
                    'error' => $token['error_description'] ?? $token['error'],
                ])
            );
        }

        $client->setAccessToken($token);

        return new Drive($client);
    }
}
