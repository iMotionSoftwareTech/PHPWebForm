<!DOCTYPE HTML>  
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>People's Data</title>
        <link rel="stylesheet" href="css\site.css">
        <script src="js/site.js"></script>
    </head>
    <body> 
        <?php
                // Database connection
                $servername = "localhost";
                $username = "root";
                $password = "";
                $database = "people";

                $conn = new PDO(
                    "mysql:host=$servername;dbname=$database",
                    $username,
                    $password
                );

                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Search
                $search = $_GET["search"] ?? "";

                // Items per page
                $limit = $_GET["limit"] ?? 10;

                // Current page
                $page = $_GET["page"] ?? 1;
                $page = max(1, (int)$page);
                $offset = ($page - 1) * $limit;

                // Count records
                $countSql = "
                SELECT COUNT(*)
                FROM t_users
                WHERE
                name LIKE :search
                OR email LIKE :search
                ";

                $countStmt = $conn->prepare($countSql);

                $countStmt->execute([
                    "search"=>"%".$search."%"
                ]);

                $totalRecords = $countStmt->fetchColumn();

                $totalPages = ceil($totalRecords / $limit);

                // Retrieve users
                $sql = "
                SELECT *
                FROM t_users
                WHERE
                name LIKE :search
                OR email LIKE :search
                ORDER BY id ASC
                LIMIT :limit
                OFFSET :offset
                ";

                $stmt = $conn->prepare($sql);

                $stmt->bindValue(
                ":search",
                "%".$search."%"
                );

                $stmt->bindValue(
                ":limit",
                (int)$limit,
                PDO::PARAM_INT
                );

                $stmt->bindValue(
                ":offset",
                (int)$offset,
                PDO::PARAM_INT
                );

                $stmt->execute();

                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        ?>
        
        <main>
            <section class="user-section">
                <div class="page-header">
                    <h2>View Records</h2>
                </div>
                <div class="user-toolbar">
                    <div class="toolbar-left">
                        <button id="btnNewUser" class="btn-primary">
                            + New User
                        </button>
                    </div>                       
                    <div class="toolbar-right">
                         <form method="GET">
                        <input
                            type="text"
                            name="search"
                            placeholder="Search..."
                            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                        <label>Items per page</label>
                        <select name="limit" onchange="this.form.submit()">
                            <option value="5">5</option>
                            <option value="10" selected>10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                        </select>
                    </form>
                    </div>
                </div>            
                <div id="usersContainer" class="users-grid">
                    <table>
                        <tr>
                            <th>ID</th><th>Name</th><th>Email</th><th>Website</th><th>Comment</th><th>Gender</th>
                        </tr>
                        <tbody>
                            <?php if (count($users) > 0): ?>
                                <?php foreach ($users as $row): ?>
                                    <tr>
                                        <td><?= $row['Id'] ?></td>
                                        <td><?= $row['Name'] ?></td>
                                        <td><?= $row['Email'] ?></td>
                                        <td><?= $row['Website'] ?></td>
                                        <td><?= $row['Comment'] ?></td>
                                        <td><?= $row['Gender'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="no-records">
                                        No records found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div id="usersPagination" class="pagination"></div>
                <div id="userModal" class="modal">
                    <div class="modal-content">
                        <span class="close">&times;</span>
                        <?php include("php_validation.php"); ?>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>