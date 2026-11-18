<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unsubscribe Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .card-optout {
            max-width: 500px;
            border-radius: 1rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>
    <div class="card card-optout p-4 p-md-5 text-center bg-white">
        @if($success)
            <div class="mb-3 text-success">
                <i class="bi bi-check-circle-fill display-3"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">You Have Been Unsubscribed</h4>
            <p class="text-muted mb-4">
                <strong>{{ $email }}</strong> has been added to our suppression list and removed from all future email campaigns sent by <strong>{{ $company }}</strong>.
            </p>
            <div class="alert alert-light border small text-secondary">
                You will not receive any further automated outreach touches from this campaign.
            </div>
        @else
            <div class="mb-3 text-danger">
                <i class="bi bi-exclamation-circle-fill display-3"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Unsubscribe Request</h4>
            <p class="text-muted mb-4">{{ $message ?? 'The opt-out link is invalid or has already been processed.' }}</p>
        @endif
    </div>
</body>
</html>
