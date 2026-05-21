<!DOCTYPE html>
<html>
<head>
    <title>Consumption Alert</title> <!-- Document title -->
</head>
<body>
    <h1>Usage Alert: {{ ucfirst($type) }}</h1> <!-- Header showing capitalized type -->
    
    <p>Hello {{ $user->name }},</p> <!-- Personalized greeting -->
    
    <p>This is a notification that your <strong>{{ $type }}</strong> consumption has exceeded your set limit.</p> <!-- Warning message -->
    
    <ul>
        <li><strong>Current Usage:</strong> {{ $current_usage }}</li> <!-- Display current usage -->
        <li><strong>Monthly Limit:</strong> {{ $limit }}</li> <!-- Display user's limit -->
    </ul>
    
    <p>Please check your usage to avoid high costs.</p> <!-- Advice to user -->
    
    <p>Thank you,</p> <!-- Closing -->
    <p>Water & Electricity Tracker Team</p> <!-- Signature -->
</body>
</html>
