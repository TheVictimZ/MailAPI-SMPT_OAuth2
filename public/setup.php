<?php
/**
 * Database Setup Script
 * Run this once to create the database schema
 */

require_once __DIR__ . '/../app/config/config.php';

echo "<h2>Database Setup</h2>";

try {
    // Connect to MySQL without database
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT,
        DB_USERNAME,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    echo "<p>✓ Connected to MySQL</p>";

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_DATABASE . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p>✓ Database created or verified: " . DB_DATABASE . "</p>";

    // Use the database
    $pdo->exec("USE `" . DB_DATABASE . "`");
    echo "<p>✓ Selected database</p>";

    // Read schema file
    $schemaFile = __DIR__ . '/../database/schema.sql';
    if (!file_exists($schemaFile)) {
        echo "<p style='color:red'>✗ Schema file not found: $schemaFile</p>";
        exit;
    }

    $schema = file_get_contents($schemaFile);
    echo "<p>✓ Read schema file</p>";

    // Execute schema
    $pdo->exec($schema);
    echo "<p>✓ Schema executed successfully</p>";

    // Verify tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<h3>Created Tables:</h3><ul>";
    foreach ($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";

    echo "<p style='color:green'><strong>✓ Database setup complete!</strong></p>";
    echo "<p><a href='login'>Go to Login</a></p>";

} catch (PDOException $e) {
    echo "<p style='color:red'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
