<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - Course Enquiry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #c0c1c5ff 0%, #e8e6eaff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
        .error-container {
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }
        .error-icon {
            font-size: 100px;
            margin-bottom: 30px;
        }
        h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
        }
        .btn-home {
            background: white;
            color: #0944f6ff;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 30px;
            display: inline-block;
            transition: transform 0.3s;
        }
        .btn-home:hover {
            transform: scale(1.05);
            color: #764ba2;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-container">
            <div class="error-icon"></div>
            <h1>404</h1>
            <h2>Page Not Found</h2>
            
            
            <a href="{{ url('/') }}" class="btn-home">
                Go to Home Page
            </a>
        </div>
    </div>
</body>
</html>