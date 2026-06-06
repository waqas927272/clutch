<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    // Replace this with your actual logic to retrieve the API key
    // Replace this with your actual logic to retrieve the API key
    private $apiKey;

    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        #Define Terragon apiKey
        $this->apiKey = terragon_api_key();
    }

    /**
     * getMessages
     *
     * @param  string $status       Status of the message (running, creation in progress, pending approval, stopped, completed, rejected)
     * @param  string $channel      Which channel to use to create message (whatsapp, sms)
     * @param  string $from         Pagination of messages
     * @param  string $searchQuery  Search for a specific message by name
     *
     * @return array JSON response with success or error information.
     *
     * Usage Example:  $messages = $this->getMessages('completed', 'whatsapp', 0, 'search_keyword');
     */
    public function getMessages($status = 'running', $channel = 'sms', $from = 0, $searchQuery = '')
    {
        $endpoint = 'https://api.tmc.terragongroup.com/services/message';
        $data = [
            'status' => $status,
            'channel' => $channel,
            'from' => $from,
            'search_query' => $searchQuery,
        ];

        $response = Http::withHeaders(
            [
                'Accept' => 'application/json',
                'x-api-key' => $this->apiKey,
            ]
        )->get($endpoint, $data);

        if ($response->successful()) {
            # Return the response Json if the request was successful
            $response = $response->json();
        } else {
            // Handle error
            $response = $response->json();
            // Log the error
            Log::error("Terragon Get Message HTTP Request Error from {$endpoint}: " . $response);
            // Handle error using $error
        }

        return $response;
    }

    /**
     * sendCampaign
     *
     * @param array $params
     *   - 'name' (string): Unique name for the bulk message campaign.
     *   - 'channel' (string): Which channel to use to create a message (whatsapp, sms).
     *   - 'content' (array): Content of the message.
     *   - 'phonenumberId' (string): Identifier for the phone number.
     *   - 'messageType' (string): Type of message (PUSH for OneWay, CHAT for Two Way).
     *   - 'status' (string): Status of the message campaign (DRAFT | PENDING APPROVAL | RUNNING).
     *   - 'objective' (string): Objective of the campaign (Brand Awareness | Traffic).
     *   - 'budget' (int): Number of profiles to target.
     *   - 'immediate' (bool): Specify if the campaign is immediate.
     *   - 'startDateTime' (string|null): Start time of the campaign (optional).
     *   - 'endDateTime' (string|null): End time of the campaign (optional).
     *   - 'segmentId' (string|null): Identifier for the audience segment (optional).
     *   - 'phoneNumbers' (array|string): Recipients' phone numbers (required).
     *
     * @return array JSON response with success or error information.
     */
    public function sendCampaign($params = [])
    {
        // Set default values for parameters
        $params = array_merge([
            'name' => 'Clutch Campaign - ' . time(),
            'channel' => 'sms',
            'content' => [
                "type" => "TEXT",
                "text" => "Test",
            ],
            'phonenumberId' => null,
            'messageType' => 'PUSH',
            'landingPagesURL' => '',
            'status' => 'PENDING APPROVAL',
            'objective' => 'Brand Awareness',
            'budget' => 1,
            'immediate' => true,
            'startDateTime' => null,
            'endDateTime' => null,
            'segmentId' => "Segment" . time(),
            'phoneNumbers' => [''],
        ], $params);

        // Check if phoneNumbers is an array, if not, convert it to an array
        if (is_array($params['phoneNumbers'])) {
            $filteredPhoneNumbers = array_filter($params['phoneNumbers'], function ($value) {
                return !is_null($value) && $value !== '';
            });

            $phoneNumbersCount = count($filteredPhoneNumbers);
        } else {
            // If phoneNumbers is a string, count non-null and non-empty values in the string
            $phoneNumbersCount = strlen(trim($params['phoneNumbers'])) > 0 ? 1 : 0;
        }

        // get budget count from phone numbers in array
        if (is_null($params['budget']) || $params['budget'] !== $phoneNumbersCount) {
            $params['budget'] = $phoneNumbersCount;
        }

        $endpoint = 'https://api.tmc.terragongroup.com/services/message';

        $data = [
            "name" => $params['name'] . time(),
            "channel" => $params['channel'],
            "content" => $params['content'],
            "messageType" => $params['messageType'],
            "senderName" => "Clutch",
            "landingPagesURL" => $params['landingPagesURL'],
            "status" => $params['status'],
            "objective" => $params['objective'],
            'phonenumberId' => $params['phonenumberId'],
            "budget" => $params['budget'],
            "schedule" => [
                'immediate' => $params['immediate'],
                'timeline' => [
                    'start' => $params['startDateTime'],
                    'end' => $params['endDateTime'],
                ],
            ],
            "audience" => [
                "segmentId" => $params['segmentId'],
                "phoneNumbers" => $params['phoneNumbers'],
            ],
        ];

        // Iterate through the array and remove keys with empty values
        foreach ($data as $key => $value) {
            if ($value === null || $value === '' || $value === false) {
                unset($data[$key]);
            }
        }

        // Send the data to API endpoint and return response.
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'x-api-key' => $this->apiKey,
        ])->post($endpoint, $data);

        if ($response->successful()) {
            # Return the response Json if the request was successful
            $response = $response->json();
        } else {
            // Handle error
            $response = $response->json();
            // Log the error
            Log::error("Terragon Message HTTP Request Error from {$endpoint}: " . $response);
        }
        return $response;
    }

    /**
     * sendOTP
     *
     * @param  string $channel Which channel to use to create a message (whatsapp, sms).
     * @param  int $phoneNumber OTP Recipients' phone number (required)
     * @param  array $params
     *   - 'name' (string): Template name (OTP).
     *   - 'language' (string): whatsapp template language (en_US).
     *   - 'phonenumberId' (string): Identifier for the phone number.
     *
     * @return mixed JSON response with success or error information.
     */
    public function sendOTP($channel, $phoneNumber, $params = [])
    {
        $endpoint = "https://api.tmc.terragongroup.com/services/otp";

        // Merge the params with the default params
        $params = array_merge([
            'name' => 'otp',
            'language' => 'en_US',
            'senderName' => 'Clutch',
            'phonenumberId' => '724' . $phoneNumber . '943',
            'phoneNumber' => $phoneNumber,
        ], $params);

        // Create the data array
        $data = [
            'phoneNumber' => $phoneNumber,
            'channel' => $channel,
        ];

        // If the channel is sms, add the sender name and phone number
        if (strtolower($channel) === 'sms') {
            $data += [
                'senderName' => $params['senderName'],
            ];
            // If the channel is whatsapp, add the template name, language, and phone number
        } elseif (strtolower($channel) === 'whatsapp') {
            $data += [
                'template' => [
                    'name' => $params['name'],
                    'language' => $params['language'],
                ],
                'phonenumberId' => $params['phonenumberId'],
            ];
        }

        // Iterate through the array and return an error if a key with empty values is found
        foreach ($data as $key => $value) {
            if ($value === null || $value === '' || $value === false) {
                return json_encode(['error' => true, 'message' => $key . ' not found']);
            }
        }

        // Make the post request with the headers and data
        $response = Http::withHeaders(
            [
                'Content-Type' => 'application/json',
                'x-api-key' => $this->apiKey,
            ]
        )->post($endpoint, $data);

        // Check if the request was successful
        if ($response->successful()) {

            # Return the response Json if the request was successful
            $response = $response->json();

            $success = strpos($response['responseCode'], 'SUCCESS') !== false;

            $response = [
                'error' => $success ? false : true,
                'code' => $response['responseCode'],
                'message' => $success ? 'OTP Sent' : $response['message'],
                'token' => $success ? $response['verificationToken'] : null,
            ];
        } else {
            # Otherwise, store the error response json and log the error
            $response = $response->json();
            Log::error("Terragon OTP Request Error from {$endpoint}: " . $response);
        }

        return $response;
    }

    /**
     * Sends an OTP (One-Time Password) using the specified channel.
     *
     * @param string $channel The communication channel (e.g., 'sms', 'whatsapp').
     * @param string $phoneNumber The recipient's phone number.
     * @param array $params Additional parameters for customization.
     * @return mixed JSON response with success or error information.
     */
    public function verifyOTP($otp, $referenceId, $token, $channel)
    {
        $endpoint = "https://api.tmc.terragongroup.com/services/verifyOTP";

        $data = [
            'verificationToken' => $token,
            "channelReferenceId" => $referenceId,
            "otp" => $otp,
            "channel" => $channel,
        ];

        // Iterate through the array and return an error if a key with empty values is found
        foreach ($data as $key => $value) {
            if ($value === null || $value === '' || $value === false) {
                return json_encode(['error' => true, 'message' => $key . ' not found']);
            }
        }

        $response = Http::withHeaders(
            [
                'Content-Type' => 'application/json',
                'x-api-key' => $this->apiKey,
            ]
        )->post($endpoint, $data);

        // Check if the request was successful
        if ($response->successful()) {
            # Return the response body if the request was successful
            $response = $response->json();
            $response = [
                'error' => strpos($response['responseCode'], 'SUCCESS') === false,
                'code' => $response['responseCode'],
                'message' => $response['message']
            ];
        } else {
            # Otherwise, store the error response body and log the error
            $response = $response->json();
            Log::error("Terragon OTP Request Error from {$endpoint}: " . $response);
        }

        return $response;
    }


    /**
     * Process WhatsApp messages.
     * This function retrieves and processes WhatsApp messages
     *
     * @return array|void
     *
     * Usage Example: $this->processWhatsAppMessage();
     */
    public function processWhatsAppMessage()
    {
        $data = $this->getMessages('', '');

        foreach ($data['response'] as $message) {
            // Extract relevant information from $message and process accordingly
            $id = $message['_source']['id'];
            $name = $message['_source']['name'];
            $channel = $message['_source']['channel'];
            $content = json_decode($message['_source']['content'], true);
            $phonenumberId = $message['_source']['phonenumberId'];
            $messageType = $message['_source']['messageType'];
            $status = $message['_source']['status'];
            $budget = $message['_source']['budget'];
            // ... extract other fields as needed

            // Log the details
            info("WhatsApp Message ID: $id, Name: $name, Channel: $channel, Status: $status");
        }
        return $data;
    }

    /**
     * Process SMS messages.
     * This function retrieves and processes SMS messages
     *
     * @return array|void
     *
     * Usage Example: $this->processSmsMessage();
     */
    public function processSmsMessage()
    {
        $data = $this->getMessages('rejected', 'sms');

        foreach ($data['response'] as $message) {
            // Extract relevant information from $message and process accordingly
            $id = $message['_source']['id'];
            $name = $message['_source']['name'];
            $channel = $message['_source']['channel'];
            $content = json_decode($message['_source']['content'], true);
            $messageType = $message['_source']['messageType'];
            $status = $message['_source']['status'];
            $budget = $message['_source']['budget'];
            // ... extract other fields as needed

            // Log the details
            $data =    [
                'SMS Message ID' => $id,
                'Name' => $name,
                'Channel' => $channel,
                'Status' => $status,
                'Message Type' => $messageType,
                'Budget' => $budget,
                'Content' => $content,
            ];
            // ... process the message as needed
            return info(var_export($data));
        }
        return $data;
    }

    /**
     * sendWhatsAppCampaign
     *
     * @param  string $name             Unique name for the bulk message campaign
     * @param  string $text             Message content
     * @param  string $templateName     Name of the template
     * @param  array $params            Parameter values of the template
     *   - 'phonenumberId' (string): Identifier for the phone number.
     *   - 'messageType' (string): Type of message (PUSH for OneWay, CHAT for Two Way).
     *   - 'status' (string): Status of the message campaign (DRAFT | PENDING APPROVAL | RUNNING).
     *   - 'objective' (string): Objective of the campaign (Brand Awareness | Traffic).
     *   - 'budget' (int): Number of profiles to target.
     *   - 'immediate' (bool): Specify if the campaign is immediate.
     *   - 'startDateTime' (string|null): Start time of the campaign (optional).
     *   - 'endDateTime' (string|null): End time of the campaign (optional).
     *   - 'segmentId' (string|null): Identifier for the audience segment (optional).
     *   - 'phoneNumbers' (array|string|null): Recipients' phone numbers (required).
     * @return array
     * Usage Example: $this->sendWhatsAppCampaign('Test WhatsApp', "It's that time of the year again!! Join us as we celebrate the {{1}} season...", 'holiday_season', 'en', ['DIS20', '20%', '30th November 2022', 'https://demo'], 'IMAGE', 'https://example.com/image.jpg', '484575796253066', 'DRAFT', 100, true, null, null, 'Segment123', ['+2348088885976', '+2349020009096']);
     */
    public function sendWhatsAppCampaign($name, $text, $phoneNumbers, $params = [])
    {
        // Set default values for parameters empty or non exixting array key
        $params = array_merge([
            'contentType' => 'TEMPLATE',
            'contentTemplate' => [
                "name" => 'holiday_season',
                'language' => 'en',
            ],
            'contentParams' => [],
            'contentMedia' => [
                'type' => 'IMAGE',
                'url' => '',
            ],
            'phonenumberId' => '',
            'messageType' => 'PUSH',
            'landingPageURL' => '',
            'status' => 'DRAFT',
            'objective' => 'Brand Awareness',
            'budget' => 1,
            'immediate' => true,
            'startDateTime' => null,
            'endDateTime' => null,
            'segmentId' => "Segment" . time(),
        ], $params);

        if (!empty($name)) {
            $name .= '-' . time();
        } else {
            return response()->json(
                [
                    'error' => true,
                    'message' => 'no title found',
                    'data' => null,
                ]
            );
        }

        $whatsAppData = [
            'name' => $name,
            'channel' => 'WHATSAPP',
            'content' => [
                "type" => $params['contentType'],
                "text" => $text,
                "templateInfo" => [
                    "name" => $params['contentTemplate']['name'],
                    'language' => $params['contentTemplate']['language'],
                ],
                'params' => $params['contentParams'],
                'media' => [
                    'type' => $params['contentMedia']['type'],
                    'url' => $params['contentMedia']['url'],
                ],

            ],
            "phonenumberId" => $params['phonenumberId'],
            'messageType' => $params['messageType'],
            'landingPagesURL' => $params['landingPageURL'],
            'status' => $params['status'],
            'objective' => $params['objective'],
            'budget' => $params['budget'],
            'immediate' => $params['immediate'],
            'startDateTime' => $params['startDateTime'],
            'endDateTime' => $params['endDateTime'],
            'segmentId' => $params['segmentId'],
            'phoneNumbers' => $phoneNumbers,
        ];

        return $this->sendCampaign($whatsAppData);
    }

    /**
     * sendSmsCampaign
     *
     * @param  string $name             Unique name for the bulk message campaign
     * @param  string $text             SMS content
     * @param  array|string $phoneNumbers Recipients' phone numbers (required)
     * @param array $params
     *   - 'messageType' (string): Type of message (PUSH for OneWay, CHAT for Two Way).
     *   - 'status' (string): Status of the message campaign (DRAFT | PENDING APPROVAL | RUNNING).
     *   - 'objective' (string): Objective of the campaign (Brand Awareness | Traffic).
     *   - 'budget' (int): Number of profiles to target.
     *   - 'immediate' (bool): Specify if the campaign is immediate.
     *   - 'startDateTime' (string|null): Start time of the campaign (optional).
     *   - 'endDateTime' (string|null): End time of the campaign (optional).
     *   - 'segmentId' (string|null): Identifier for the audience segment (optional).
     * @return array
     *
     * Usage Example: $this->sendSmsCampaign('Test SMS', 'This is a test SMS message.', ['+2349020009096', '+2348088885976'], ['messageType' => 'PUSH', 'status' => 'DRAFT', 'budget' => 50, 'immediate' => false, 'startDateTime' => '2022-02-28T08:00:00Z', 'endDateTime' => '2022-02-28T18:00:00Z', 'segmentId' => 'Segment456']);
     */
    public function sendSmsCampaign($name, $text, $phoneNumbers, $params = [])
    {
        // Set default values for parameters empty or non exixting array key
        $params = array_merge([
            'messageType' => 'PUSH',
            'landingPageURL' => '',
            'status' => 'RUNNING',
            'objective' => 'Brand Awareness',
            'budget' => 1,
            'immediate' => true,
            'startDateTime' => null,
            'endDateTime' => null,
            'segmentId' => "Segment" . time(),
        ], $params);

        if (!empty($name)) {
            $name .= '-' . time();
        } else {
            return response()->json(
                [
                    'error' => true,
                    'message' => 'no title found',
                    'data' => null,
                ]
            );
        }

        $smsData = [
            'name' => $name,
            'channel' => 'SMS',
            'content' => [
                "type" => "TEXT",
                "text" => $text,
            ],
            'messageType' => $params['messageType'],
            'landingPagesURL' => $params['landingPageURL'],
            'status' => $params['status'],
            'objective' => $params['objective'],
            'budget' => $params['budget'],
            'immediate' => $params['immediate'],
            'startDateTime' => $params['startDateTime'],
            'endDateTime' => $params['endDateTime'],
            'segmentId' => $params['segmentId'],
            'phoneNumbers' => $phoneNumbers,
        ];

        return $this->sendCampaign($smsData);
    }

}
