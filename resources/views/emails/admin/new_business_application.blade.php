<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Business Application</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; width: 35%; font-weight: 600; }
        .footer { margin-top: 30px; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <h2>New Business Application Received</h2>
        <p>A new business application has been submitted. Details are below:</p>

        <table>
            <tr>
                <th>Company Name</th>
                <td>{{ $application->company_name }}</td>
            </tr>
            <tr>
                <th>Business Type</th>
                <td>{{ $application->business_type }}</td>
            </tr>
            <tr>
                <th>Contact Person</th>
                <td>{{ $application->contact_person }}</td>
            </tr>
            <tr>
                <th>Business Email</th>
                <td>{{ $application->business_email }}</td>
            </tr>
            <tr>
                <th>Country</th>
                <td>{{ $application->country }}</td>
            </tr>
            <tr>
                <th>Sales Channel</th>
                <td>{{ $application->sales_channel }}</td>
            </tr>
            <tr>
                <th>Company Website</th>
                <td>{{ $application->company_website ?? '-' }}</td>
            </tr>
            <tr>
                <th>Brands Carried</th>
                <td>{{ $application->brands_carried }}</td>
            </tr>
            <tr>
                <th>Submitted At</th>
                <td>{{ $application->created_at?->format('Y-m-d H:i:s') }}</td>
            </tr>
        </table>

        <div class="footer">
            <p>This is an automated notification from {{ config('app.name') }}.</p>
        </div>
    </div>
</body>
</html>
