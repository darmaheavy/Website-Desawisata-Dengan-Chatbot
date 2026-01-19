<?php

namespace App\Http\Controllers;

use App\Services\DialogFlowService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DialogFlowController extends Controller
{
    protected $dialogFlowService;

    public function __construct(DialogFlowService $dialogFlowService)
    {
        $this->dialogFlowService = $dialogFlowService;
    }

    public function webhook(Request $request)
    {
        $sessionId = $request->session ?? Str::uuid();
        $text = $request->input('message');

        if (empty($text)) {
            return response()->json([
                'error' => 'Message is required'
            ], 400);
        }

        try {
            $response = $this->dialogFlowService->detectIntent($sessionId, $text);
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function chat(Request $request)
    {
        return view('chat');
    }
} 