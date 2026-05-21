<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Postman_like_client
{
    public function request($method, $url, $options = array())
    {
        $method = strtoupper($method);
        $headers = isset($options['headers']) ? $options['headers'] : array();
        $body = isset($options['body']) ? $options['body'] : null;
        $timeout = isset($options['timeout']) ? (int)$options['timeout'] : 30;
        $cookieFile = isset($options['cookie_file']) ? $options['cookie_file'] : sys_get_temp_dir() . '/ci3_cookie_jar.txt';
        $referer = isset($options['referer']) ? $options['referer'] : null;

        $ch = curl_init();

        $defaultHeaders = array(
            'Accept: */*',
            'Accept-Language: en-US,en;q=0.9,vi;q=0.8',
            'Cache-Control: no-cache',
            'Pragma: no-cache',
            'Connection: keep-alive',
            'User-Agent: PostmanRuntime/7.43.0'
        );

        $finalHeaders = array_merge($defaultHeaders, $headers);

        $curlOptions = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HTTPHEADER => $finalHeaders,
            CURLOPT_ENCODING => '', // tự giải nén gzip/deflate/br nếu server hỗ trợ
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_COOKIEJAR => $cookieFile,
            CURLOPT_COOKIEFILE => $cookieFile,
        );

        if ($referer) {
            $curlOptions[CURLOPT_REFERER] = $referer;
        }

        switch ($method) {
            case 'POST':
                $curlOptions[CURLOPT_POST] = true;
                if ($body !== null) {
                    $curlOptions[CURLOPT_POSTFIELDS] = $body;
                }
                break;

            case 'PUT':
            case 'PATCH':
            case 'DELETE':
                $curlOptions[CURLOPT_CUSTOMREQUEST] = $method;
                if ($body !== null) {
                    $curlOptions[CURLOPT_POSTFIELDS] = $body;
                }
                break;

            default:
                $curlOptions[CURLOPT_HTTPGET] = true;
                break;
        }

        curl_setopt_array($ch, $curlOptions);

        $response = curl_exec($ch);

        if ($response === false) {
            $error = curl_error($ch);
            $errno = curl_errno($ch);
            curl_close($ch);

            return array(
                'success' => false,
                'status_code' => 0,
                'headers' => array(),
                'body' => null,
                'curl_error' => $error,
                'curl_errno' => $errno,
                'info' => array()
            );
        }

        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $info = curl_getinfo($ch);

        $rawHeaders = substr($response, 0, $headerSize);
        $bodyText = substr($response, $headerSize);

        curl_close($ch);

        return array(
            'success' => ($statusCode >= 200 && $statusCode < 300),
            'status_code' => $statusCode,
            'headers' => $this->parseHeaders($rawHeaders),
            'raw_headers' => $rawHeaders,
            'body' => $bodyText,
            'curl_error' => null,
            'curl_errno' => 0,
            'info' => $info
        );
    }

    private function parseHeaders($rawHeaders)
    {
        $headers = array();
        $lines = preg_split("/\r\n|\n|\r/", trim($rawHeaders));

        foreach ($lines as $line) {
            if (strpos($line, ':') !== false) {
                list($key, $value) = explode(':', $line, 2);
                $key = trim($key);
                $value = trim($value);

                if (!isset($headers[$key])) {
                    $headers[$key] = $value;
                } else {
                    if (!is_array($headers[$key])) {
                        $headers[$key] = array($headers[$key]);
                    }
                    $headers[$key][] = $value;
                }
            }
        }

        return $headers;
    }
}
