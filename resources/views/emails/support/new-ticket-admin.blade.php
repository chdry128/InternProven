<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Support Ticket #{{ $ticket->id }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #F8FAFC;
            color: #172B43;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 24px auto;
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            overflow: hidden;
        }
        .header {
            background-color: #142B4A;
            padding: 24px 32px;
        }
        .brand-name {
            font-size: 20px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
        }
        .badge {
            display: inline-block;
            background-color: #187A63;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 9999px;
            margin-top: 8px;
        }
        .content {
            padding: 32px;
        }
        .info-card {
            background-color: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 16px;
            margin: 16px 0;
            font-size: 14px;
        }
        .message-box {
            background-color: #F8FAFC;
            border-left: 4px solid #187A63;
            padding: 16px;
            margin: 20px 0;
            font-size: 14px;
            line-height: 1.6;
            white-space: pre-wrap;
        }
        .footer {
            background-color: #F8FAFC;
            padding: 20px 32px;
            font-size: 12px;
            color: #64748B;
            border-top: 1px solid #E2E8F0;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td style="vertical-align: middle; padding-right: 12px;">
                        <img src="{{ rtrim(config('app.url', 'https://internproven.in'), '/') }}/images/branding/brand-mark-white.png" alt="InternProven" width="40" height="40" style="display: block; width: 40px; height: 40px; border: 0;" />
                    </td>
                    <td style="vertical-align: middle;">
                        <h1 class="brand-name"><span style="color:#FFFFFF;">Intern</span><span style="color:#2ED3B7;">Proven</span> Support Desk</h1>
                        <span class="badge">New Support Ticket Created</span>
                    </td>
                </tr>
            </table>
        </div>
        <div class="content">
            <h2 style="font-size: 18px; margin-top: 0; color: #142B4A;">Ticket #{{ $ticket->id }}: {{ $ticket->subject }}</h2>
            <div class="info-card">
                <p style="margin: 4px 0;"><strong>Student:</strong> {{ $student->name }} ({{ $student->email }})</p>
                <p style="margin: 4px 0;"><strong>Category:</strong> {{ $ticket->category }}</p>
                <p style="margin: 4px 0;"><strong>Status:</strong> {{ strtoupper($ticket->status) }}</p>
                <p style="margin: 4px 0;"><strong>Submitted:</strong> {{ $ticket->created_at->format('M d, Y H:i T') }}</p>
            </div>
            <p style="font-weight: bold; margin-bottom: 6px;">Initial Message:</p>
            <div class="message-box">{{ $messageBody }}</div>
            <p style="font-size: 13px; color: #475569;">
                You can review and reply to this ticket in the <a href="{{ config('app.url') }}/admin/support/{{ $ticket->id }}" style="color: #187A63; font-weight: bold;">Admin Support Inbox</a>.
            </p>
        </div>
        <div class="footer">
            InternProven Academic & Industry Certification Directorate &bull; Confidential Support Communication
        </div>
    </div>
</body>
</html>
