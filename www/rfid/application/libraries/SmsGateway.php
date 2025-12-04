<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SMS Gateway Client Library
 * 
 * PHP implementation of the C# SMS Gateway Client
 * Uses cURL for HTTP requests and json_encode/json_decode for JSON handling
 * 
 * API Server: http://192.168.100.47:8080
 * API Key: EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk
 */
class SmsGateway {
    
    private $apiBaseUrl;
    private $apiKey;
    private $timeout;
    private $customEndpoint; // Allow custom endpoint configuration
    
    /**
     * Constructor
     * 
     * @param string $apiBaseUrl Base URL of the SMS API server
     * @param string $apiKey API key for authentication
     * @param int $timeout Request timeout in seconds
     * @param string $customEndpoint Optional custom endpoint path (e.g., '/sms/send')
     */
    public function __construct($apiBaseUrl = 'http://192.168.100.47:8080', $apiKey = 'EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk', $timeout = 10, $customEndpoint = null) {
        $this->apiBaseUrl = rtrim($apiBaseUrl, '/');
        $this->apiKey = $apiKey;
        $this->timeout = $timeout; // Reduced default timeout to 10 seconds for faster response
        $this->customEndpoint = $customEndpoint;
    }
    
    /**
     * Set custom endpoint path
     * 
     * @param string $endpoint Endpoint path (e.g., '/sms/send')
     */
    public function setCustomEndpoint($endpoint) {
        $this->customEndpoint = $endpoint;
    }
    
    /**
     * Test API connection with a specific endpoint
     * Useful for debugging to find the correct endpoint
     * 
     * @param string $endpoint Endpoint to test (e.g., '/sms/send')
     * @param string $phoneNumber Test phone number
     * @param string $message Test message
     * @return array Result with detailed information
     */
    public function testEndpoint($endpoint, $phoneNumber = '09123456789', $message = 'Test') {
        $url = $this->apiBaseUrl . $endpoint;
        $data = [
            'phoneNumber' => $phoneNumber,
            'message' => $message
        ];
        
        $results = [];
        
        // Test different methods and content types
        $methods = ['POST', 'GET'];
        $contentTypes = ['json', 'form', 'query'];
        $authMethods = [0, 1, 2, 3];
        
        foreach ($methods as $method) {
            foreach ($contentTypes as $contentType) {
                foreach ($authMethods as $authMethod) {
                    $testUrl = $url;
                    if ($method === 'GET' && $contentType === 'query') {
                        $queryString = http_build_query($data);
                        $testUrl .= (strpos($testUrl, '?') !== false ? '&' : '?') . $queryString;
                    }
                    
                    $result = $this->makeRequest($method, $testUrl, ($method === 'GET' && $contentType === 'query' ? null : $data), $contentType, $authMethod);
                    
                    $results[] = [
                        'method' => $method,
                        'content_type' => $contentType,
                        'auth_method' => $authMethod,
                        'url' => $testUrl,
                        'http_code' => $result['http_code'] ?? 0,
                        'success' => $result['success'] ?? false,
                        'error' => $result['error'] ?? 'No error',
                        'response' => isset($result['response']) ? substr(json_encode($result['response']), 0, 200) : ''
                    ];
                    
                    if ($result['success']) {
                        return [
                            'success' => true,
                            'working_config' => [
                                'method' => $method,
                                'content_type' => $contentType,
                                'auth_method' => $authMethod,
                                'endpoint' => $endpoint
                            ],
                            'result' => $result,
                            'all_tests' => $results
                        ];
                    }
                }
            }
        }
        
        return [
            'success' => false,
            'endpoint' => $endpoint,
            'all_tests' => $results,
            'message' => 'No working configuration found for this endpoint'
        ];
    }
    
    /**
     * Send a single SMS message
     * 
     * @param string $phoneNumber Recipient phone number
     * @param string $message SMS message content
     * @return array Response array with 'success', 'message_id', 'error' keys
     */
    public function sendSms($phoneNumber, $message, $simSlot = 0) {
        // Use the correct endpoint and format based on API documentation
        $url = $this->apiBaseUrl . '/send-sms';
        
        // Use correct parameter names: recipient (not phoneNumber), message, simSlot
        $data = [
            'recipient' => $phoneNumber,
            'message' => $message,
            'simSlot' => $simSlot
        ];
        
        // Use Authorization Bearer header (authMethod 2)
        return $this->makeRequest('POST', $url, $data, 'json', 2);
    }
    
    /**
     * Send bulk SMS messages
     * 
     * @param array $messages Array of messages, each with 'phoneNumber' and 'message' keys
     * @return array Response array with 'success', 'results', 'error' keys
     */
    public function sendBulkSms($recipients, $message, $simSlot = 0) {
        // API expects: recipients array, message string, simSlot
        // If first parameter is array of arrays (old format), convert it
        if (isset($recipients[0]) && is_array($recipients[0])) {
            $recipientList = [];
            $messageText = $message;
            foreach ($recipients as $msg) {
                if (isset($msg['phoneNumber'])) {
                    $recipientList[] = $msg['phoneNumber'];
                } elseif (isset($msg['phone'])) {
                    $recipientList[] = $msg['phone'];
                } elseif (isset($msg['recipient'])) {
                    $recipientList[] = $msg['recipient'];
                }
                // Use first message text if not provided
                if (empty($messageText) && isset($msg['message'])) {
                    $messageText = $msg['message'];
                }
            }
            $recipients = $recipientList;
            $message = $messageText ?: 'Bulk SMS message';
        }
        
        $url = $this->apiBaseUrl . '/send-bulk';
        
        $data = [
            'recipients' => $recipients,
            'message' => $message,
            'simSlot' => $simSlot
        ];
        
        // Use Authorization Bearer header (authMethod 2)
        return $this->makeRequest('POST', $url, $data, 'json', 2);
    }
    
    /**
     * Get message status by message ID
     * 
     * @param string $messageId Message ID to check
     * @return array Response array with 'success', 'status', 'error' keys
     */
    public function getMessageStatus($messageId) {
        $url = $this->apiBaseUrl . '/message/' . urlencode($messageId) . '/status';
        
        // Use Authorization Bearer header (authMethod 2)
        return $this->makeRequest('GET', $url, null, 'json', 2);
    }
    
    /**
     * Get SMS statistics
     * 
     * @return array Response array with 'success', 'statistics', 'error' keys
     */
    public function getStatistics() {
        $url = $this->apiBaseUrl . '/statistics';
        
        // Use Authorization Bearer header (authMethod 2)
        return $this->makeRequest('GET', $url, null, 'json', 2);
    }
    
    /**
     * Make HTTP request to the API
     * 
     * @param string $method HTTP method (GET, POST, etc.)
     * @param string $url Full URL
     * @param array $data Request data (for POST requests)
     * @param string $contentType Content type: 'json', 'form', or 'query'
     * @param int $authMethod Authentication method
     * @return array Response array
     */
    private function makeRequest($method, $url, $data = null, $contentType = 'json', $authMethod = 0) {
        // For GET requests with query parameters
        if ($method === 'GET' && $data !== null && $contentType === 'query') {
            $queryString = http_build_query($data);
            $url .= (strpos($url, '?') !== false ? '&' : '?') . $queryString;
            $data = null; // Don't send data in body for GET
        }
        
        // Check if cURL is available
        if (function_exists('curl_init')) {
            return $this->makeRequestWithCurl($method, $url, $data, $contentType, $authMethod);
        } elseif (ini_get('allow_url_fopen')) {
            return $this->makeRequestWithFileGetContents($method, $url, $data, $contentType, $authMethod);
        } else {
            return [
                'success' => false,
                'error' => 'Neither cURL nor allow_url_fopen is enabled. Please enable one of them in php.ini',
                'http_code' => 0
            ];
        }
    }
    
    /**
     * Make HTTP request using cURL
     * 
     * @param string $method HTTP method (GET, POST, etc.)
     * @param string $url Full URL
     * @param array $data Request data (for POST requests)
     * @param string $contentType Content type: 'json', 'form', or 'query'
     * @param int $authMethod Authentication method: 0=X-API-Key header, 1=apiKey in URL, 2=Authorization header, 3=apikey header
     * @return array Response array
     */
    private function makeRequestWithCurl($method, $url, $data = null, $contentType = 'json', $authMethod = 0) {
        $ch = curl_init();
        
        // Add API key to URL if authMethod is 1
        if ($authMethod === 1) {
            $separator = (strpos($url, '?') !== false) ? '&' : '?';
            $url .= $separator . 'apiKey=' . urlencode($this->apiKey);
        }
        
        // Set common cURL options with optimizations
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // Reduced connection timeout
        curl_setopt($ch, CURLOPT_TCP_NODELAY, true); // Disable Nagle's algorithm for faster transmission
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, false); // Reuse connections for better performance
        curl_setopt($ch, CURLOPT_FORBID_REUSE, false); // Allow connection reuse
        
        // Set headers based on content type and auth method
        $headers = [];
        
        if ($contentType === 'json') {
            $headers[] = 'Content-Type: application/json';
        } elseif ($contentType === 'form') {
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        }
        
        // Add API key header based on auth method (skip if API key is in body)
        $apiKeyInBody = ($data !== null && is_array($data) && (isset($data['apiKey']) || isset($data['apikey']) || isset($data['api_key']) || isset($data['key'])));
        
        if (!$apiKeyInBody) {
            if ($authMethod === 0) {
                $headers[] = 'X-API-Key: ' . $this->apiKey;
            } elseif ($authMethod === 2) {
                $headers[] = 'Authorization: Bearer ' . $this->apiKey;
            } elseif ($authMethod === 3) {
                $headers[] = 'apikey: ' . $this->apiKey;
            } elseif ($authMethod === 4) {
                $headers[] = 'API-Key: ' . $this->apiKey;
            } elseif ($authMethod === 5) {
                $headers[] = 'Authorization: ' . $this->apiKey;
            }
        }
        
        $headers[] = 'Accept: application/json';
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        // Set method-specific options
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data !== null) {
                if ($contentType === 'json') {
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                } else {
                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                }
            }
        } elseif ($method === 'GET') {
            curl_setopt($ch, CURLOPT_HTTPGET, true);
        }
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        
        curl_close($ch);
        
        // Handle cURL errors
        if ($curlError) {
            return [
                'success' => false,
                'error' => 'cURL Error: ' . $curlError,
                'http_code' => 0,
                'url' => $url
            ];
        }
        
        return $this->processResponse($response, $httpCode, $url);
    }
    
    /**
     * Make HTTP request using file_get_contents (fallback when cURL is not available)
     * 
     * @param string $method HTTP method (GET, POST, etc.)
     * @param string $url Full URL
     * @param array $data Request data (for POST requests)
     * @param string $contentType Content type: 'json', 'form', or 'query'
     * @param int $authMethod Authentication method
     * @return array Response array
     */
    private function makeRequestWithFileGetContents($method, $url, $data = null, $contentType = 'json', $authMethod = 0) {
        // Add API key to URL if authMethod is 1
        if ($authMethod === 1) {
            $separator = (strpos($url, '?') !== false) ? '&' : '?';
            $url .= $separator . 'apiKey=' . urlencode($this->apiKey);
        }
        
        // Set headers based on content type and auth method
        $headers = [];
        
        if ($contentType === 'json') {
            $headers[] = 'Content-Type: application/json';
        } elseif ($contentType === 'form') {
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        }
        
        // Add API key header based on auth method (skip if API key is in body)
        $apiKeyInBody = ($data !== null && is_array($data) && (isset($data['apiKey']) || isset($data['apikey']) || isset($data['api_key']) || isset($data['key'])));
        
        if (!$apiKeyInBody) {
            if ($authMethod === 0) {
                $headers[] = 'X-API-Key: ' . $this->apiKey;
            } elseif ($authMethod === 2) {
                $headers[] = 'Authorization: Bearer ' . $this->apiKey;
            } elseif ($authMethod === 3) {
                $headers[] = 'apikey: ' . $this->apiKey;
            } elseif ($authMethod === 4) {
                $headers[] = 'API-Key: ' . $this->apiKey;
            } elseif ($authMethod === 5) {
                $headers[] = 'Authorization: ' . $this->apiKey;
            }
        }
        
        $headers[] = 'Accept: application/json';
        
        // Build header string
        $headerString = '';
        foreach ($headers as $header) {
            $headerString .= $header . "\r\n";
        }
        
        $options = [
            'http' => [
                'method' => $method,
                'header' => rtrim($headerString),
                'timeout' => $this->timeout,
                'ignore_errors' => true,
                'follow_location' => 0, // Don't follow redirects for speed
                'max_redirects' => 0
            ]
        ];
        
        if ($method === 'POST' && $data !== null) {
            if ($contentType === 'json') {
                $options['http']['content'] = json_encode($data);
            } else {
                $options['http']['content'] = http_build_query($data);
            }
        }
        
        $context = stream_context_create($options);
        
        // Suppress warnings for HTTP errors (we'll handle them manually)
        $response = @file_get_contents($url, false, $context);
        
        // Get HTTP response code from headers
        $httpCode = 200;
        if (isset($http_response_header)) {
            preg_match('/HTTP\/\d\.\d\s+(\d+)/', $http_response_header[0], $matches);
            if (isset($matches[1])) {
                $httpCode = (int)$matches[1];
            }
        }
        
        // If file_get_contents failed, check for errors
        if ($response === false) {
            $error = error_get_last();
            $errorMessage = $error['message'] ?? 'Unknown error';
            
            // Provide user-friendly error messages for common connection issues
            if (stripos($errorMessage, 'connection refused') !== false || 
                stripos($errorMessage, 'connection timed out') !== false ||
                stripos($errorMessage, 'failed to connect') !== false ||
                stripos($errorMessage, 'no connection could be made') !== false ||
                stripos($errorMessage, 'name or service not known') !== false ||
                stripos($errorMessage, 'network is unreachable') !== false) {
                $errorMessage = 'SMS Gateway not connected or unreachable - Please check gateway connection';
            } elseif (stripos($errorMessage, 'timeout') !== false) {
                $errorMessage = 'SMS Gateway connection timeout - Gateway may be offline or slow to respond';
            } elseif (stripos($errorMessage, 'unknown error') !== false || empty($errorMessage)) {
                $errorMessage = 'SMS Gateway not connected or unreachable - Please check gateway connection';
            }
            
            return [
                'success' => false,
                'error' => $errorMessage,
                'http_code' => $httpCode,
                'url' => $url
            ];
        }
        
        return $this->processResponse($response, $httpCode, $url);
    }
    
    /**
     * Process HTTP response
     * 
     * @param string $response Raw response
     * @param int $httpCode HTTP status code
     * @param string $url Optional URL for debugging
     * @return array Response array
     */
    private function processResponse($response, $httpCode, $url = null) {
        // Decode JSON response
        $decodedResponse = json_decode($response, true);
        
        // Handle HTTP errors
        if ($httpCode >= 200 && $httpCode < 300) {
            // Success response
            if ($decodedResponse !== null) {
                return [
                    'success' => true,
                    'data' => $decodedResponse,
                    'http_code' => $httpCode,
                    'message_id' => isset($decodedResponse['messageId']) ? $decodedResponse['messageId'] : 
                                   (isset($decodedResponse['id']) ? $decodedResponse['id'] : null),
                    'status' => isset($decodedResponse['status']) ? $decodedResponse['status'] : null
                ];
            } else {
                return [
                    'success' => true,
                    'data' => $response,
                    'http_code' => $httpCode
                ];
            }
        } else {
            // Error response
            $errorMessage = 'HTTP Error ' . $httpCode;
            if ($decodedResponse !== null && isset($decodedResponse['error'])) {
                $errorMessage = $decodedResponse['error'];
            } elseif ($decodedResponse !== null && isset($decodedResponse['message'])) {
                $errorMessage = $decodedResponse['message'];
            } elseif (!empty($response)) {
                $errorMessage = $response;
            }
            
            // Add URL to error for debugging
            if ($url) {
                $errorMessage .= ' (URL: ' . $url . ')';
            }
            
            return [
                'success' => false,
                'error' => $errorMessage,
                'http_code' => $httpCode,
                'response' => $decodedResponse !== null ? $decodedResponse : $response,
                'url' => $url
            ];
        }
    }
    
    /**
     * Format phone number for SMS
     * Returns local format: 09xxxxxxxxx (Philippines)
     * 
     * @param string $phone Phone number to format
     * @return string Formatted phone number in 09xxxxxxxxx format
     */
    public function formatPhoneNumber($phone) {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Convert to local format (09xxxxxxxxx)
        if (strlen($phone) == 12 && substr($phone, 0, 2) == '63') {
            // International format: 639xxxxxxxxx -> 09xxxxxxxxx
            $phone = '0' . substr($phone, 2);
        } elseif (strlen($phone) == 11 && substr($phone, 0, 2) == '63') {
            // International format without leading 9: 63xxxxxxxxx -> 09xxxxxxxxx
            $phone = '0' . substr($phone, 2);
        } elseif (strlen($phone) == 10 && substr($phone, 0, 1) == '9') {
            // 10 digits starting with 9: 9xxxxxxxxx -> 09xxxxxxxxx
            $phone = '0' . $phone;
        } elseif (strlen($phone) == 10 && substr($phone, 0, 1) != '0') {
            // 10 digits not starting with 0: xxxxxxxxxx -> 09xxxxxxxxx (assume starts with 9)
            if (substr($phone, 0, 1) == '9') {
                $phone = '0' . $phone;
            }
        } elseif (strlen($phone) == 11 && substr($phone, 0, 2) != '09') {
            // 11 digits but not 09 format: might be 63xxxxxxxxx
            if (substr($phone, 0, 2) == '63') {
                $phone = '0' . substr($phone, 2);
            }
        }
        
        // Ensure it's in 09xxxxxxxxx format (11 digits starting with 09)
        if (strlen($phone) == 11 && substr($phone, 0, 2) == '09') {
            return $phone;
        } elseif (strlen($phone) == 10 && substr($phone, 0, 1) == '9') {
            return '0' . $phone;
        }
        
        // Return as-is if already in correct format or can't be converted
        return $phone;
    }
}

