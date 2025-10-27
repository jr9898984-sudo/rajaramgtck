<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Branch Report</title>
</head>
<body>
    <p>Hi Sir/Madam,</p>

    <p>The report for <strong>{{ $branchName }}</strong> ({{ $stateName }})
       for <strong>{{ $formattedMonthYear }}</strong> has been generated successfully.</p>

    <p>Total files attached: <strong>{{ $totalFiles ?? 'N/A' }}</strong></p>

    <p>Please find the attached ZIP file containing all relevant documents.</p>


    <p>Best regards,<br>
       Tech Team</p>
</body>
</html>
       