<?php
// Disable strict error reporting so the page doesn't crash on SQL errors
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect('localhost', 'hogwarts_user', 'MagicPassword123', 'hogwarts_db');

$results = '';
$debug_query = '';

if (isset($_POST['search'])) {
    $name = $_POST['username'];
    $query = "SELECT * FROM students WHERE name = '$name'";
    $debug_query = "Executed Query: " . $query; // Helpful for the creator to see
    
    $res = mysqli_query($conn, $query);

    if ($res && mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            $results .= "<div style='border:1px solid #d4af37; padding:10px; margin:10px; background: #002b52;'>";
            $results .= "<strong>Name:</strong> " . $row['name'] . "<br>";
            $results .= "<strong>House:</strong> " . $row['house'] . "<br>";
            $results .= "<strong>Notes:</strong> " . $row['notes'];
            $results .= "</div>";
        }
    } elseif (!$res) {
        // Show the SQL error instead of crashing (Great for learning!)
        $results = "<p style='color: #ff4444;'><b>SQL Error:</b> " . mysqli_error($conn) . "</p>";
    } else {
        $results = "<p style='color: orange;'>No wizard found by that name.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hogwarts | Student Records</title>
    <style>
        body { background-color: #001a33; color: white; font-family: serif; text-align: center; padding-top: 50px; }
        .login-box { background: #002b52; border: 2px solid #d4af37; padding: 40px; display: inline-block; width: 400px; box-shadow: 0 0 20px black; }
        input[type='text'] { padding: 10px; width: 80%; margin-bottom: 20px; background: #f0e68c; border: none; font-size: 1.1rem; }
        input[type='submit'] { padding: 10px 20px; background: #d4af37; border: none; cursor: pointer; font-weight: bold; }
        .debug { color: #666; font-size: 0.8rem; margin-top: 20px; font-family: monospace; }
    </style>
</head>
<body>
    <nav><a href='index.php' style="color: #d4af37; text-decoration: none;">← Back to Notice Board</a></nav>
    <h1>Restricted Student Records</h1>
    <div class='login-box'>
        <form method='POST'>
            <input type='text' name='username' placeholder='Enter Student Name' required><br>
            <input type='submit' name='search' value='Search Records'>
        </form>
    </div>
	    
    <div style='margin-top: 30px; text-align: left; width: 60%; margin-left: auto; margin-right: auto;'>
        <?php echo $results; ?>
    </div>

    <div class='debug'>
        <?php echo $debug_query; ?>
    </div>
</body>
</html>
