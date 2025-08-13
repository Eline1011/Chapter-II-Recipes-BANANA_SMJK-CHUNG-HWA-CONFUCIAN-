<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Information | BlackGold Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <h1>Chapter II Admin Dashboard</h1>
            <nav class="admin-nav">
                <a href="admin_index.html" class="nav-link">Home</a>
                <a href="login.html" class="nav-link logout">Logout</a>
            </nav>
        </header>
        
        <main class="admin-main">
            <div class="panel-header">
            <h2>User Information</h2>
            <div class="panel-actions">
                <form method="post" action="" style="display:inline;">
                <button type="submit" name="export" class="btn gold-btn">Export Data</button>
                </form>
                <form method="get" action="" style="display:inline;">
                <button type="submit" class="btn dark-btn">Refresh</button>
                </form>
            </div>
            </div>
            
            <div class="table-container">
            <table>
                <thead>
                <tr>
                    <th>No.</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Register Time</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php
                // Export functionality
                if (isset($_POST['export'])) {
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "blackgold_auth";
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                    }
                    header('Content-Type: text/csv; charset=utf-8');
                    header('Content-Disposition: attachment; filename=users_export.csv');
                    $output = fopen('php://output', 'w');
                    fputcsv($output, array('No.', 'Username', 'Email', 'Register Time'));
                    $sql = "SELECT username, email, created_at FROM users";
                    $result = $conn->query($sql);
                    $serialNumber = 1;
                    if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        fputcsv($output, array($serialNumber, $row['username'], $row['email'], $row['created_at']));
                        $serialNumber++;
                    }
                    }
                    fclose($output);
                    $conn->close();
                    exit();
                }

                // Handle delete action
                if (isset($_POST['delete_user'])) {
                    $delete_id = intval($_POST['delete_user']);
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "blackgold_auth";
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                    }
                    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                    $stmt->bind_param("i", $delete_id);
                    $stmt->execute();
                    $stmt->close();
                    $conn->close();
                    // Refresh page after deletion
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit();
                }

                // Connect to the database
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "blackgold_auth";

                $conn = new mysqli($servername, $username, $password, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Query users table (add id for actions)
                $sql = "SELECT id, username, email, password, created_at FROM users";
                $result = $conn->query($sql);

                // Check for errors
                if (!$result) {
                    die("Query failed: " . $conn->error);
                }
                // Counter for serial numbers
                $serialNumber = 1;

                // Check if there are any rows returned
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>".$serialNumber."</td>";
                    echo "<td>".htmlspecialchars($row["username"])."</td>";
                    echo "<td>".htmlspecialchars($row["email"])."</td>";
                    // Always mask the password, do not attempt to reveal it
                    echo "<td class='password-cell'>••••••••</td>";
                    echo "<td>".$row["created_at"]."</td>";
                    echo "<td class='actions'>
                        <form method=\"post\" action=\"\" style=\"display:inline;\">
                            <input type=\"hidden\" name=\"view_user\" value=\"".htmlspecialchars($row["id"])."\">
                            <button type=\"submit\" class=\"action-btn view\" title=\"View\"><i class=\"fas fa-eye\"></i></button>
                        </form>
                        <form method=\"get\" action=\"edit_user.php\" style=\"display:inline;\">
                            <input type=\"hidden\" name=\"id\" value=\"".htmlspecialchars($row["id"])."\">
                            <button type=\"submit\" class=\"action-btn edit\" title=\"Edit\"><i class=\"fas fa-edit\"></i></button>
                        </form>
                        <form method=\"post\" action=\"\" style=\"display:inline;\" onsubmit=\"return confirm('Are you sure you want to delete this user?');\">
                            <input type=\"hidden\" name=\"delete_user\" value=\"".htmlspecialchars($row["id"])."\">
                            <button type=\"submit\" class=\"action-btn delete\" title=\"Delete\"><i class=\"fas fa-trash\"></i></button>
                        </form>
                          </td>";
                    echo "</tr>";
                    $serialNumber++;
                    }
                } else {
                    echo "<tr><td colspan='6' class='no-data'>No users found</td></tr>";
                }
                $conn->close();

                // Handle view action (simple modal)
                if (isset($_POST['view_user'])) {
                    $view_id = intval($_POST['view_user']);
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "blackgold_auth";
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                    }
                    $stmt = $conn->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
                    $stmt->bind_param("i", $view_id);
                    $stmt->execute();
                    $stmt->bind_result($v_username, $v_email, $v_created_at);
                    if ($stmt->fetch()) {
                    echo "<script>
                        alert('Username: ".addslashes($v_username)."\\nEmail: ".addslashes($v_email)."\\nRegistered: ".addslashes($v_created_at)."');
                        window.location = 'admin.php';
                    </script>";
                    }
                    $stmt->close();
                    $conn->close();
                }
                ?>
                </tbody>
            </table>
            </div>
        </main>
        
        <footer class="admin-footer">
            <p>© <span id="year"></span> Chapter II Recipe Admin | Premium Dashboard</p>
        </footer>
    </div>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
        // Passwords are always masked for security; no toggle functionality provided.
    </script>
</body>
</html>