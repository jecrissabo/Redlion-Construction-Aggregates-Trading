<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Test</title>
</head>
<body>
    <h2>Send Test SMS</h2>

    @if(session('result'))
        <pre>{{ print_r(session('result'), true) }}</pre>
    @endif

    <form method="POST" action="/sms-send">
        @csrf
        <div>
            <label>Number</label>
            <input type="text" name="number" placeholder="09123456789">
        </div>
        <br>
        <div>
            <label>Message</label>
            <textarea name="message" placeholder="Your message"></textarea>
        </div>
        <br>
        <button type="submit">Send SMS</button>
    </form>
</body>
</html>