<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\DialogflowService;

class ChatbotController extends Controller
{
    /**
     * Tampilkan halaman chatbot
     */
    public function index()
    {
        return view('chatbot');
    }

    /**
     * Kirim pesan ke Dialogflow
     */
    public function send(Request $request)
    {
        // Ambil input dari request
        $message = $request->input('message');
        $sessionId = $request->input('session_id', 'user_' . time());
        $projectId = env('DIALOGFLOW_PROJECT_ID');

        // Validasi input
        if (empty($message)) {
            return response()->json([
                'reply' => 'Pesan tidak boleh kosong.',
                'success' => false,
                'error' => 'Empty message'
            ], 400);
        }

        if (empty($projectId)) {
            return response()->json([
                'reply' => 'Konfigurasi Dialogflow tidak lengkap.',
                'success' => false,
                'error' => 'Missing project ID'
            ], 500);
        }

        try {
            // Panggil DialogflowService
            $response = DialogflowService::detectIntent($projectId, $message, $sessionId);
            
            if ($response['success']) {
                // Response sukses
                return response()->json([
                    'reply' => $response['fulfillment_text'],
                    'success' => true,
                    'intent' => $response['intent_name'],
                    'confidence' => $response['confidence'],
                    'query_text' => $response['query_text'],
                    'session_id' => $response['session_id']
                ]);
            } else {
                // Response error dari Dialogflow
                return response()->json([
                    'reply' => $response['fulfillment_text'],
                    'success' => false,
                    'error' => $response['error'],
                    'session_id' => $response['session_id']
                ], 500);
            }
            
        } catch (\Throwable $e) {
            // Catch any unexpected errors
            return response()->json([
                'reply' => 'Terjadi kesalahan di server: ' . $e->getMessage(),
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test koneksi Dialogflow
     */
    public function test()
    {
        $projectId = env('DIALOGFLOW_PROJECT_ID');
        
        try {
            $result = DialogflowService::testConnection($projectId);
            
            return response()->json([
                'status' => 'Test completed',
                'result' => $result
            ]);
            
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'Test failed',
                'error' => $e->getMessage(),
                'project_id' => $projectId
            ], 500);
        }
    }

    /**
     * Debug informasi sistem
     */
    public function debug()
    {
        $projectId = env('DIALOGFLOW_PROJECT_ID');
        $credentialsFile = env('GOOGLE_APPLICATION_CREDENTIALS', 'drabot-bkks-80b52c7e81a0.json');
        $credentialsPath = storage_path('app/' . $credentialsFile);

        return response()->json([
            'project_id' => $projectId,
            'credentials_file' => $credentialsFile,
            'credentials_path' => $credentialsPath,
            'file_exists' => file_exists($credentialsPath),
            'file_readable' => is_readable($credentialsPath),
            'storage_path' => storage_path('app/'),
            'env_values' => [
                'DIALOGFLOW_PROJECT_ID' => env('DIALOGFLOW_PROJECT_ID'),
                'GOOGLE_APPLICATION_CREDENTIALS' => env('GOOGLE_APPLICATION_CREDENTIALS')
            ]
        ]);
    }
}