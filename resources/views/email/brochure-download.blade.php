<!DOCTYPE html>
<html>
<head>
    <title>Brochure Download Request</title>
</head>
<body>
    <h2>New Brochure Download Request</h2>
    <p>A user has requested to download the brochure. Here are their details:</p>
    
    <table style="border-collapse: collapse; width: 100%;">
        <tr>
            <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Field</th>
            <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Value</th>
        </tr>
        <tr>
            <td style="border: 1px solid #ddd; padding: 8px;">Name</td>
            <td style="border: 1px solid #ddd; padding: 8px;">{{ $userData['name'] }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #ddd; padding: 8px;">Email</td>
            <td style="border: 1px solid #ddd; padding: 8px;">{{ $userData['email'] }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #ddd; padding: 8px;">Phone</td>
            <td style="border: 1px solid #ddd; padding: 8px;">{{ $userData['phone'] }}</td>
        </tr>
    </table>
    
    <p>Date and Time: {{ now()->format('Y-m-d H:i:s') }}</p>
</body>
</html>