<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { width: 100%; max-width: 600px; margin: 20px auto; border: 1px solid #eee; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header { background: #0a2342; color: #ffffff; padding: 30px; text-align: center; }
        .header img { max-height: 50px; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 22px; }
        .content { padding: 30px; background: #ffffff; }
        .field { margin-bottom: 20px; border-bottom: 1px solid #f9f9f9; padding-bottom: 10px; }
        .label { font-weight: bold; color: #004b8d; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 5px; }
        .value { font-size: 16px; color: #23242b; }
        .message-box { background: #f4f1eb; padding: 20px; border-radius: 8px; margin-top: 10px; border-left: 4px solid #004b8d; }
        .footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>{{ $subject }}</h2>
        </div>
        
        <div class="content">
            <div class="field">
                <span class="label">Full Name</span>
                <span class="value">{{ $name }}</span>
            </div>
            
            <div class="field">
                <span class="label">Email Address</span>
                <span class="value">{{ $email }}</span>
            </div>
            
            <div class="field">
                <span class="label">Phone Number</span>
                <span class="value">{{ $phone }}</span>
            </div>
            
            @if($userMessage)
            <div class="field">
                <span class="label">Message / Details</span>
                <div class="message-box">
                    {{ $userMessage }}
                </div>
            </div>
            @endif
            
            <div class="field" style="border: none;">
                <span class="label">Source Form</span>
                <span class="value" style="text-transform: capitalize;">{{ $formType }} Page Form</span>
            </div>
        </div>
        
        <div class="footer">
            <p>This email was sent from the Scafmos Scaffolding website contact form.</p>
            <p>&copy; {{ date('Y') }} Scafmos Scaffolding & Engineering Co. LLC. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

