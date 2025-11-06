<?php
//  Connect to the database
require_once("settings.php");
$dbconn = @mysqli_connect($host, $user, $pwd, $sql_db);

if ($dbconn) {

    //Create SQL query
    $query = "SELECT * FROM cars";

    // Execute SQL query
    $result = mysqli_query($dbconn, $query);

    // Process the result
    if ($result) {
        echo "<h2>Used Cars List</h2>";

        if (mysqli_num_rows($result) > 0) {
            echo "<table border='1' cellpadding='10'>";
            echo "<tr>
                    <th>Car ID</th>
                    <th>Make</th>
                    <th>Model</th>
                    <th>Price ($)</th>
                    <th>Year of Manufacture</th>
                  </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row["car_id"] . "</td>";
                echo "<td>" . $row["make"] . "</td>";
                echo "<td>" . $row["model"] . "</td>";
                echo "<td>" . $row["price"] . "</td>";
                echo "<td>" . $row["yom"] . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p>There are no cars to display.</p>";
        }

    } else {
        echo "<p>Query failed.</p>";
    }

    //Close connection
    mysqli_close($dbconn);

} else {
    echo "<p>Unable to connect to the database.</p>";
}
?>
