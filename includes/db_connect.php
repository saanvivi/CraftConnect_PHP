<?php
// MongoDB PHP driver required. Backend to replace with real connection.
// composer require mongodb/mongodb or enable MongoDB extension.
$mongoUri = getenv('MONGO_URI') ?: 'mongodb://localhost:27017';
$client = new MongoDB\Client($mongoUri);
$db = $client->selectDatabase('craftconnect');
?>