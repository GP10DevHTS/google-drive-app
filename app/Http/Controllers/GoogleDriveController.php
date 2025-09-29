<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;
use Google\Service\Drive;

class GoogleDriveController extends Controller
{
    protected function getClient()
    {
        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->addScope(Drive::DRIVE_FILE);

        return $client;
    }

    public function redirect()
    {
        $client = $this->getClient();
        return redirect()->away($client->createAuthUrl());
    }

    public function callback(Request $request)
    {
        $client = $this->getClient();
        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        // Store token temporarily in session (later we’ll use DB per company)
        session(['google_token' => $token]);

        return response()->json([
            'message' => 'Google Drive connected!',
            'token' => $token
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate(['file' => 'required|file']);

        $client = $this->getClient();
        $token = session('google_token');

        if (!$token) {
            return response()->json(['error' => 'Google not connected'], 401);
        }

        $client->setAccessToken($token);

        // Refresh token if expired
        if ($client->isAccessTokenExpired() && isset($token['refresh_token'])) {
            $client->fetchAccessTokenWithRefreshToken($token['refresh_token']);
            session(['google_token' => $client->getAccessToken()]);
        }

        $driveService = new Drive($client);

        $fileMetadata = new Drive\DriveFile([
            'name' => $request->file('file')->getClientOriginalName()
        ]);

        $content = file_get_contents($request->file('file')->getRealPath());

        $file = $driveService->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => $request->file('file')->getMimeType(),
            'uploadType' => 'multipart'
        ]);

        return response()->json([
            'message' => 'File uploaded successfully',
            'file_id' => $file->id
        ]);
    }
}
