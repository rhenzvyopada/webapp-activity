<?php
include 'db/dbconnect.php';

$aid = isset($_SESSION['aid']) ? $_SESSION['aid'] : null;
$firstname = isset($_SESSION['firstname']) ? $_SESSION['firstname'] : '';
$lastname = isset($_SESSION['lastname']) ? $_SESSION['lastname'] : '';

if (!$aid) {

    echo "<p class='timeline-message'>Please log in to see posts.</p>";
    exit();
}

$sql = "SELECT account.aid,
               account.firstname,
               account.lastname,
               post.pid,
               post.content,
               post.post_date,
               post.post_time
        FROM account
        INNER JOIN post ON account.aid = post.aid
        ORDER BY post.post_date DESC, post.post_time DESC;";

$result = $con->query($sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='post'>";
        echo "<div class='post-name'>";
        // Display the post author
        echo htmlspecialchars($row['firstname'] . " " . $row['lastname']);
        echo "</div>";
        echo "<div class='post-content'>";
        echo htmlspecialchars($row['content']);
        echo "</div>";
        echo "</div>";
    }
} else {
    echo "<p class='timeline-message'>No posts found.</p>";
}

$con->close();