<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Claim Created</title>
</head>
<body>
    <h5>Hi {{ $name }},</h5>
    <p>You have created a claim request. Below are the details:</p>

    <table border="1" style="border-collapse:collapse;">
        <tbody>
            <tr>
                <td style="border: 1px solid #dddddd; padding: 5px 10px;">
                    Reference Number
                </td>
                <td style="border: 1px solid #dddddd; padding: 5px 10px;">
                    {{ $claimId }}
                </td>
            </tr>
            <tr>
                <td style="border: 1px solid #dddddd; padding: 5px 10px;">
                    Company
                </td>
                <td style="border: 1px solid #dddddd; padding: 5px 10px;">
                    {{ $customerNo }}
                </td>
            </tr>
            <tr>
                <td style="border: 1px solid #dddddd; padding: 5px 10px;">
                    Details
                </td>
                <td style="border: 1px solid #dddddd; padding: 5px 10px;">
                    {{ $subject }}
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>
