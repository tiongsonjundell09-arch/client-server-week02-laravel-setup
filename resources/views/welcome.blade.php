<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .card {
            width: 500px;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 30px;
            text-align: center;
            color: #1f2937;
        }

        .info {
            display: flex;
            padding: 14px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .label {
            width: 160px;
            font-weight: bold;
            color: #374151;
        }

        .value {
            color: #111827;
        }
    </style>
</head>

<body>

    <div class="card">

        <h1>Student Information</h1>

        <div class="info">
            <div class="label">Student Name:</div>
            <div class="value">Jundell Flores Tiongson</div>
        </div>

        <div class="info">
            <div class="label">Student Number:</div>
            <div class="value">0122-1663</div>
        </div>

        <div class="info">
            <div class="label">Course:</div>
            <div class="value">Bachelor of science in Information Technology</div>
        </div>

        <div class="info">
            <div class="label">Section:</div>
            <div class="value">3B</div>
        </div>

        <div class="info">
            <div class="label">Subject:</div>
            <div class="value">ITST 302 – Client-Server Technologies</div>
        </div>

        <div class="info">
            <div class="label">Current Date:</div>
            <div class="value">{{ date('F d, Y') }}</div>
        </div>

    </div>

</body>
</html>