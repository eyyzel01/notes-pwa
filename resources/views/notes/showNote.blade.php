<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>showNotes</title>
    <style>
      
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            text-align: center;
            background-color: rgba(216, 209, 221, 0.8);
          
        }
        h1 {
            color: #333;
        }
        a {
            text-decoration: none;
            color: black;
            background-color: blue;
            padding: 10px 15px;
            border-radius: 10px;
        }

    </style>
</head>
<body>

<br><br>
    <h1>Hazel Mae M.Leyes</h1>   
    <br><br>
    <form action="{{ route('login') }}" class="auth">
        <a href='{{ route('login') }}'>
        Back to Notes
    </a>
    
    
    <br>
    
    </form>
</body>
</html>