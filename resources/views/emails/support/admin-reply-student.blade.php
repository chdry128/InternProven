<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Ticket #{{ $ticket->id }} Update</title>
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
        .greeting {
            font-size: 16px;
            font-weight: 600;
            color: #142B4A;
            margin-bottom: 12px;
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
        .btn-container {
            margin: 24px 0;
            text-align: center;
        }
        .btn {
            display: inline-block;
            background-color: #187A63;
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 12px 24px;
            border-radius: 8px;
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
                        <h1 class="brand-name"><span style="color:#FFFFFF;">Intern</span><span style="color:#2ED3B7;">Proven</span> Support</h1>
                        <span class="badge">Support Agent Reply</span>
                    </td>
                </tr>
            </table>
        </div>
        <div class="content">
            <div class="greeting">Hello {{ $student->name }},</div>
            <p style="font-size: 14px; line-height: 1.5; color: #475569;">
                A member of the InternProven support team has responded to your support ticket <strong>#{{ $ticket->id }} ("{{ $ticket->subject }}")</strong>.
            </p>

            <p style="font-weight: bold; font-size: 14px; margin-bottom: 4px;">Support Message:</p>
            <div class="message-box">{{ $replyMessage->message }}</div>

            <div class="btn-container">
                <a href="{{ config('app.url') }}/support/{{ $ticket->id }}" class="btn">View Ticket &amp; Reply</a>
            </div>

            <p style="font-size: 12px; color: #64748B; line-height: 1.5;">
                If your issue has been resolved, no further action is needed. If you still require assistance, please reply directly through your student portal workspace.
            </p>
        </div>
        <div class="footer">
            InternProven &bull; Real Experience. Verified Skills. &bull; <a href="{{ config('app.url') }}" style="color: #187A63;">internproven.in</a>
        </div>
    </div>
</body>
</html>
