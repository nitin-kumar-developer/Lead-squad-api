<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $project = trim($_POST['project']);
    $source = trim($_POST['source']);

    // LeadSquared API Data
    $data_string1 = json_encode([
        ["Attribute" => "FirstName", "Value" => $name],
        ["Attribute" => "EmailAddress", "Value" => $email],
        ["Attribute" => "Phone", "Value" => $mobile],
        ["Attribute" => "mx_Project", "Value" => $project],
        ["Attribute" => "Source", "Value" => $source],
        ["Attribute" => "SourceMedium", "Value" => "CPC"],
        ["Attribute" => "SourceCampaign", "Value" => "BCB Landing Page"]
    ]);

    // API URL with keys
    $url = "https://api-in21.leadsquared.com/v2/LeadManagement.svc/Lead.Capture?accessKey=YOUR_ACCESS_KEY&secretKey=YOUR_SECRET_KEY";

    try {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_POSTFIELDS => $data_string1,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Content-Length: " . strlen($data_string1)
            ]
        ]);

        $response = curl_exec($curl);
        $obj = json_decode($response);
        curl_close($curl);

        if (isset($obj->Status) && $obj->Status === "Success") {
            echo "<script>alert('Lead submitted successfully!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error: Unable to submit lead. Please try again.'); window.location='index.php';</script>";
        }

    } catch (Exception $e) {
        curl_close($curl);
        echo "<script>alert('Something went wrong. Please try again later.'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
}
?>
