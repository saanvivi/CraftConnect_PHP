<?php
try {
    // your real connection string from MongoDB Atlas:
    $uri = "mongodb+srv://<username>:<password>@<cluster>.mongodb.net/";
    $dbName = "craftconnect"; // your database name

    // connect directly using the MongoDB driver
    $manager = new MongoDB\Driver\Manager($uri);

    //echo "<p>✅ MongoDB connection successful!</p>";
} catch (Exception $e) {
    echo "<p>❌ Connection failed: " . $e->getMessage() . "</p>";
}
?>
