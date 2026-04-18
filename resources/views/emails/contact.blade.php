<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body { font-family: Inter, Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
  .wrap { max-width: 580px; margin: 32px auto; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
  .header { background: linear-gradient(135deg, #02261a, #1a8a52); padding: 28px 32px; }
  .header h1 { color: #fff; margin: 0; font-size: 20px; font-weight: 600; }
  .header p { color: rgba(255,255,255,0.65); margin: 4px 0 0; font-size: 13px; }
  .body { padding: 32px; }
  .field { margin-bottom: 20px; }
  .label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.15em; color: #888; margin-bottom: 4px; }
  .value { font-size: 15px; color: #111; }
  .message-box { background: #f8f9f8; border-left: 3px solid #1a8a52; border-radius: 4px; padding: 16px; font-size: 14px; color: #333; line-height: 1.7; white-space: pre-wrap; }
  .footer { padding: 16px 32px; background: #f8f9f8; border-top: 1px solid #eee; font-size: 12px; color: #aaa; text-align: center; }
</style>
</head>
<body>
  <div class="wrap">
    <div class="header">
      <h1>New Portfolio Message</h1>
      <p>Someone reached out via your portfolio contact form.</p>
    </div>
    <div class="body">
      <div class="field">
        <div class="label">From</div>
        <div class="value">{{ $senderName }}</div>
      </div>
      <div class="field">
        <div class="label">Reply To</div>
        <div class="value"><a href="mailto:{{ $senderEmail }}" style="color:#1a8a52;">{{ $senderEmail }}</a></div>
      </div>
      <div class="field">
        <div class="label">Message</div>
        <div class="message-box">{{ $messageBody }}</div>
      </div>
    </div>
    <div class="footer">Sent from your portfolio · ananta.dika.mahardika@gmail.com</div>
  </div>
</body>
</html>
