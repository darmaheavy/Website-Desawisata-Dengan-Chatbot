<?php

namespace App\Services;

use Google\Cloud\Dialogflow\V2\SessionsClient;
use Google\Cloud\Dialogflow\V2\TextInput;
use Google\Cloud\Dialogflow\V2\QueryInput;
use Google\Cloud\Dialogflow\V2\QueryParameters;

class DialogFlowService
{
    protected $projectId;
    protected $sessionsClient;

    public function __construct()
    {
        $this->projectId = config('services.dialogflow.project_id');
        $this->sessionsClient = new SessionsClient([
            'credentials' => storage_path('app/drabot-bkks-80b52c7e81a0.json')
        ]);
    }

    public function detectIntent($sessionId, $text, $languageCode = 'en-US')
    {
        $session = $this->sessionsClient->sessionName($this->projectId, $sessionId);
        
        $textInput = new TextInput();
        $textInput->setText($text);
        $textInput->setLanguageCode($languageCode);

        $queryInput = new QueryInput();
        $queryInput->setText($textInput);

        $response = $this->sessionsClient->detectIntent($session, $queryInput);
        
        return [
            'query_text' => $response->getQueryResult()->getQueryText(),
            'intent' => $response->getQueryResult()->getIntent()->getDisplayName(),
            'confidence' => $response->getQueryResult()->getIntentDetectionConfidence(),
            'fulfillment_text' => $response->getQueryResult()->getFulfillmentText(),
            'parameters' => $response->getQueryResult()->getParameters()->serializeToJsonString(),
        ];
    }

    public function __destruct()
    {
        $this->sessionsClient->close();
    }
} 