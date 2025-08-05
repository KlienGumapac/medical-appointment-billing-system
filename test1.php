<?php
require_once 'vendor/autoload.php'; // Assuming Composer is used for dependencies

$request = new HTTP_Request2();
$request->setMethod(HTTP_Request2::METHOD_GET);
$request->setConfig(array(
    'follow_redirects' => TRUE
));

$request->setHeader(array(
    'Authorization' => 'App 0fb622a04612a6a50591d319cb5085fb-178610db-b36a-46c7-ba14-f51042b426fd',
    'Content-Type' => 'application/json',
    'Accept' => 'application/json'
));

// Example messageId (replace with actual messageId you received)
$messageId = '4465451656024335574217';  // Example, use actual messageId from the send API response
$request->setUrl('https://e5rng1.api.infobip.com/sms/2/delivery-reports?messageId=' . $messageId);

try {
    $response = $request->send();

    if ($response->getStatus() == 200) {
        // Parse the JSON response to make it more readable
        $responseData = json_decode($response->getBody(), true);

        echo "Delivery Report:\n";
        echo "Message ID: " . $responseData['messages'][0]['messageId'] . "\n";
        echo "Status: " . $responseData['messages'][0]['status']['description'] . "\n";
        echo "Recipient: " . $responseData['messages'][0]['to'] . "\n";
        echo "Status Group: " . $responseData['messages'][0]['status']['groupName'] . "\n";
    } else {
        echo 'Unexpected HTTP status: ' . $response->getStatus() . ' ' . $response->getReasonPhrase();
    }
} catch (HTTP_Request2_Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
