<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <title>Hogwarts | Notice Board</title>
    <style>
        body { background-color: #1a0f00; color: #f3e5ab; font-family: 'Palatino', serif; text-align: center; padding: 50px; }
        .board { background: #3d2b1f; border: 10px solid #1a110a; padding: 30px; max-width: 800px; margin: 0 auto; box-shadow: 0 0 30px #000; }
        h1 { border-bottom: 2px solid #d4af37; padding-bottom: 10px; color: #d4af37; }
        img { width: 100%; border: 3px solid #1a110a; margin-top: 20px; }
        nav { margin-bottom: 20px; }
        nav a { color: #d4af37; text-decoration: none; margin: 0 15px; font-weight: bold; }
        nav a:hover { color: #ff4444; }
    </style>
</head>
<body>
    <nav>
        <a href='index.php'>Home</a>
        <a href='login.php'>Student Records</a>
    </nav>
    <div class='board'>
        <h1>Great Hall Notice Board</h1>
        <p><i>"The castle walls have ears, but the portraits have secrets."</i></p>
        <img src='hogwarts_castle.jpg' alt='Hogwarts Castle'>
	<!-- speaking of the trio, their house name (lowercase because wacky of wizard rules) might be useful -->
        <p>A message has been intercepted. The trio is worried about Draco.</p>
    </div>
    </body>
</html>
