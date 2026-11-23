<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CameraStorage;
use Google\Client;
use Illuminate\Http\Request;

class CameraStorageController extends Controller
{
    public function index()
    {
        $menu_aktif = 'admin.camera.storage';
        $driveSetting = CameraStorage::current();

        return view('page.admin.camera.storage.index', compact('menu_aktif', 'driveSetting'));
    }

    public function connect(Request $request)
    {
        $setting = CameraStorage::current();

        $client = new Client();
        $client->setClientId($setting->client_id);
        $client->setClientSecret($setting->client_secret);
        $client->setRedirectUri($setting->redirect_uri);
        $client->addScope(\Google\Service\Drive::DRIVE_FILE);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return redirect($client->createAuthUrl());
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'nullable|string',
            'client_secret' => 'nullable|string',
            'redirect_uri' => 'nullable|string',
            'folder_happy' => 'nullable|string',
            'folder_sad' => 'nullable|string',
            'folder_angry' => 'nullable|string',
            'folder_fear' => 'nullable|string',
            'folder_surprise' => 'nullable|string',
            'folder_disgust' => 'nullable|string',
            'folder_neutral' => 'nullable|string',
            'folder_default' => 'nullable|string',
        ]);

        $setting = CameraStorage::current();

        $credentialChanged =
            $setting->client_id !== ($validated['client_id'] ?? null) ||
            $setting->client_secret !== ($validated['client_secret'] ?? null);

        if ($credentialChanged) {
            $validated['refresh_token'] = null;
        }

        $setting->update($validated);

        return redirect()
            ->route('admin.camera.storage.index')
            ->with(
                'success',
                $credentialChanged
                    ? __('camera-setup.google credential changed')
                    : __('camera-setup.save storage success')
            );
    }
    
    public function callback(Request $request)
    {
        $setting = CameraStorage::current();

        $client = new Client();
        $client->setClientId($setting->client_id);
        $client->setClientSecret($setting->client_secret);
        $client->setRedirectUri($setting->redirect_uri);

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        if (isset($token['refresh_token'])) {
            $setting->update(['refresh_token' => $token['refresh_token']]);

            return redirect()
                ->route('admin.camera.storage.index')
                ->with('success', 'Google Drive berhasil terhubung');
        }

        return redirect()
            ->route('admin.camera.storage.index')
            ->with('error', 'Gagal mendapatkan refresh token — coba hubungkan ulang');
    }
}
