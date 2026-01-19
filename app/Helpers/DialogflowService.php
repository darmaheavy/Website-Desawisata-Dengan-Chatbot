<?php

namespace App\Helpers;

use Google\Cloud\Dialogflow\V2\SessionsClient;
use Google\Cloud\Dialogflow\V2\TextInput;
use Google\Cloud\Dialogflow\V2\QueryInput;

class DialogflowService
{
    public static function detectIntent($projectId, $text, $sessionId = '123456')
    {
        try {
            $languageCode = 'id';

            // Path ke file credentials
        $credentialsPath = app_path('private/' . env('GOOGLE_APPLICATION_CREDENTIALS'));

            // Cek apakah file credentials ada
            if (!file_exists($credentialsPath)) {
                throw new \Exception("File credentials tidak ditemukan di: {$credentialsPath}");
            }

            // Validasi input
            if (empty($projectId)) {
                throw new \Exception("Project ID tidak boleh kosong");
            }

            if (empty($text)) {
                throw new \Exception("Text input tidak boleh kosong");
            }

            // Inisialisasi SessionsClient
            $sessionsClient = new SessionsClient([
                'credentials' => $credentialsPath
            ]);

            // Format session name
            $session = $sessionsClient->sessionName($projectId, $sessionId);

            // Buat text input
            $textInput = new TextInput();
            $textInput->setText($text);
            $textInput->setLanguageCode($languageCode);

            // Buat query input
            $queryInput = new QueryInput();
            $queryInput->setText($textInput);

            // Kirim request ke Dialogflow
            $response = $sessionsClient->detectIntent($session, $queryInput);
            $queryResult = $response->getQueryResult();

            // Tutup koneksi
            $sessionsClient->close();

            // Return response yang lengkap
            return [
                'success' => true,
                'fulfillment_text' => $queryResult->getFulfillmentText(),
                'query_text' => $queryResult->getQueryText(),
                'intent_name' => $queryResult->getIntent() ? $queryResult->getIntent()->getDisplayName() : 'Default Fallback Intent',
                'confidence' => $queryResult->getIntentDetectionConfidence(),
                'session_id' => $sessionId
            ];

        } catch (\Exception $e) {
            // Return error response
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'fulfillment_text' => 'Maaf.',
                'query_text' => $text ?? '',
                'intent_name' => null,
                'confidence' => 0,
                'session_id' => $sessionId
            ];
        }
    }

    /**
     * Test connection to Dialogflow
     */
    public static function testConnection($projectId = null)
    {
        if (!$projectId) {
            $projectId = env('DIALOGFLOW_PROJECT_ID');
        }

        try {
            $response = self::detectIntent($projectId, 'hello', 'test_session_' . time());
            
            return [
                'success' => $response['success'],
                'message' => $response['success'] ? 'Koneksi ke Dialogflow berhasil!' : 'Koneksi gagal',
                'project_id' => $projectId,
                'test_response' => $response
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error testing connection: ' . $e->getMessage(),
                'project_id' => $projectId
            ];
        }
    }
}