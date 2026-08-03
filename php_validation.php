<?php

// Initialise variables
$nameErr = $emailErr = $websiteErr = $commentErr = $genderErr = "";
$name = $email = $website = $comment = $gender = "";
$successMessage = "";

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    return htmlspecialchars($data, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Name
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["name"]);

        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and spaces are allowed.";
        }
    }

    // Email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email address.";
        }
    }

    // Website
    if (!empty($_POST["website"])) {

        $website = test_input($_POST["website"]);

        if (!filter_var($website, FILTER_VALIDATE_URL)) {
            $websiteErr = "Invalid website address.";
        }
    }

    // Comment
    if (!empty($_POST["comment"])) {

        $comment = test_input($_POST["comment"]);

        if (strlen($comment) > 500) {
            $commentErr = "Comments cannot exceed 500 characters.";
        }
    }

    // Gender
    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required.";
    } else {
        $gender = test_input($_POST["gender"]);
    }

    // Only insert if validation passed
    if (
        empty($nameErr) &&
        empty($emailErr) &&
        empty($websiteErr) &&
        empty($commentErr) &&
        empty($genderErr)
    ) {

        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "people";

        try {

            $conn = new PDO(
                "mysql:host=$servername;dbname=$database",
                $username,
                $password
            );

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("
                INSERT INTO t_users
                (Name, Email, Website, Comment, Gender)
                VALUES
                (:name, :email, :website, :comment, :gender)
            ");

            $stmt->bindValue(":name", $name);
            $stmt->bindValue(":email", $email);
            $stmt->bindValue(":website", $website);
            $stmt->bindValue(":comment", $comment);
            $stmt->bindValue(":gender", $gender);

            $stmt->execute();

            $conn = null;

            header("Location: index.php?success=1");
            exit();

        } catch (PDOException $e) {

            echo "<p class='error'>Database Error: "
                . htmlspecialchars($e->getMessage())
                . "</p>";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>New User</title>

<link rel="stylesheet" href="css/site.css">

</head>

<body>

<h2>Create New User</h2>

<p><span class="error">*</span> Required fields</p>

<form method="post" action="">

    <label>Name</label><br>

    <input
        type="text"
        name="name"
        value="<?= htmlspecialchars($name) ?>"
        maxlength="100"
        required>

    <span class="error"><?= $nameErr ?></span>

    <br><br>

    <label>Email</label><br>

    <input
        type="email"
        name="email"
        value="<?= htmlspecialchars($email) ?>"
        maxlength="255"
        required>

    <span class="error"><?= $emailErr ?></span>

    <br><br>

    <label>Website</label><br>

    <input
        type="url"
        name="website"
        value="<?= htmlspecialchars($website) ?>">

    <span class="error"><?= $websiteErr ?></span>

    <br><br>

    <label>Comment</label><br>

    <textarea
        name="comment"
        maxlength="500"
        rows="5"><?= htmlspecialchars($comment) ?></textarea>

    <span class="error"><?= $commentErr ?></span>

    <br><br>

    <label>Gender</label><br>

    <input
        type="radio"
        name="gender"
        value="female"
        <?= $gender == "female" ? "checked" : "" ?>>
    Female

    <input
        type="radio"
        name="gender"
        value="male"
        <?= $gender == "male" ? "checked" : "" ?>>
    Male

    <input
        type="radio"
        name="gender"
        value="other"
        <?= $gender == "other" ? "checked" : "" ?>>
    Other

    <span class="error"><?= $genderErr ?></span>

    <br><br>

    <input type="submit" value="Create User">

</form>

</body>

</html>