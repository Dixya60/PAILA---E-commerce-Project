
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once '../config/database.php';

$sql = "SELECT id, full_name, email, username, created_at
        FROM users
        ORDER BY created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Customers | PAILA Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f5f3ee;
            color: #171717;
        }

        h1 {
            margin-bottom: 10px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        a {
            text-decoration: none;
            color: #171717;
        }

        .back {
            padding: 10px 18px;
            background: #171717;
            color: white;
            border-radius: 5px;
        }

        .table-container {
            overflow-x: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #171717;
            color: white;
        }
    </style>
</head>

<body>

    <div class="top">
        <div>
            <h1>Manage Customers</h1>
            <p>View all registered customers in PAILA.</p>
        </div>

        <a href="dashboard.php" class="back">BACK TO DASHBOARD</a>
    </div>

    <div class="table-container">

        <table>
            <tr>
                <th>Customer ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Username</th>
                <th>Registration Date</th>
            </tr>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($customer = $result->fetch_assoc()): ?>

                    <tr>
                        <td>
                            <?php echo (int)$customer['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($customer['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($customer['email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($customer['username']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($customer['created_at']); ?>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5">No customers found.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</body>
</html>
