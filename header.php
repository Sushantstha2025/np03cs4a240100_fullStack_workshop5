<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portfolio Manager</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            margin: 0; 
            background-color: #000000; 
            color: #ffffff; 
            font-size: 18px;
        }

        header { 
            background: #111; 
            color: white; 
            padding: 20px 0; 
            text-align: center; 
            border-bottom: 1px solid #333;
        }

        .container { 
            max-width: 800px; 
            margin: auto; 
            padding: 20px; 
        }

        nav { margin: 20px 0; }
        
        nav a { 
            margin-right: 10px; 
            text-decoration: none; 
            color: white; 
            background-color: #007bff;
            padding: 8px 15px; 
            border-radius: 4px;
            display: inline-block;
            transition: background 0.3s;
        }

        nav a:hover {
            background-color: #0056b3; 
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
            background-color: #111;
        }

        th, td { 
            border: 1px solid #444;
            padding: 12px; 
            text-align: left; 
        }

        th {
            background-color: #222;
        }

        .error { color: #ff6b6b; font-weight: bold; }
        .success { color: #51cf66; font-weight: bold; }
        
        input, textarea {
            background-color: #222;
            color: white;
            border: 1px solid #444;
            padding: 8px;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <header>
        <h1>Student Portfolio Manager</h1>
    </header>
    <div class="container">
        <nav>
            <a href="index.php">Home</a>
            <a href="add_student.php">Add Student Info</a>
            <a href="upload.php">Upload Portfolio File</a>
            <a href="students.php">View Students</a>
        </nav>