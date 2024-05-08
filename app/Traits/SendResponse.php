<?php

namespace App\Traits;

use App\Models\RequestSuggestion;

trait SendResponse
{
    public function sendResponse(string $message, $result = [], int $statusCode = 200)
    {
        $success = false;
        if ($statusCode == 200) {
            $success = true;
        }

        $response = [
            'success' => $success,
            'message' => $message,
        ];
        if (isset($result) && !empty($result)) {
            $response['data'] = $result;
        }
        return response()->json($response, $statusCode);
    }

    public function generateSrNumber($type)
    {
        $srNumber = ($type == "request") ? "REQ" : "SUG";

        $requestSuggestion = RequestSuggestion::whereType($type)->orderby('id', 'desc')->first();
        if ($requestSuggestion) {
            $number = (int) str_replace($srNumber, "", $requestSuggestion->sr_no); //preg_match_all('!\d+!', $requestSuggestion->sr_no, $number);
            $number = $number + 1;
            $srNumber = $srNumber . $number;
        } else {
            $srNumber = $srNumber . "1";
        }
        return $srNumber;
    }
}
