<?php

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

/**
 * Database Class
 *
 * PDO wrapper with query builder and connection management
 * Provides secure database operations with prepared statements
 */
class Database
{
    /**
     * PDO connection instance
     *
     * @var PDO|null
     */
    private static ?PDO $connection = null;

    /**
     * Database configuration
     *
     * @var array
     */
    private array $config;

    /**
     * Constructor
     *
     * @param array $config Database configuration
     */
    public function __construct(array $config)
    {
        $this->config = $config;

        if (self::$connection === null) {
            $this->connect();
        }
    }

    /**
     * Establish database connection
     *
     * @return void
     * @throws PDOException
     */
    private function connect(): void
    {
        $host = $this->config['host'] ?? 'localhost';
        $port = $this->config['port'] ?? 3306;
        $database = $this->config['database'];
        $username = $this->config['username'];
        $password = $this->config['password'];
        $charset = $this->config['charset'] ?? 'utf8mb4';
        $collation = $this->config['collation'] ?? 'utf8mb4_unicode_ci';

        $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=$charset";

        $options = $this->config['options'] ?? [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ];

        try {
            self::$connection = new PDO($dsn, $username, $password, $options);

            // Set charset and collation
            self::$connection->exec("SET NAMES $charset COLLATE $collation");
        } catch (PDOException $e) {
            // Log error and rethrow
            log_message("Database connection failed: " . $e->getMessage(), 'error');
            throw new PDOException("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * Get PDO connection instance
     *
     * @return PDO
     */
    public function getConnection(): PDO
    {
        return self::$connection;
    }

    /**
     * Execute a query with prepared statement
     *
     * @param string $sql SQL query
     * @param array $params Query parameters
     * @return PDOStatement
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        try {
            $stmt = self::$connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            log_message("Query failed: " . $e->getMessage() . " | SQL: $sql", 'error');
            throw $e;
        }
    }

    /**
     * Fetch all rows
     *
     * @param string $sql SQL query
     * @param array $params Query parameters
     * @return array
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Fetch single row
     *
     * @param string $sql SQL query
     * @param array $params Query parameters
     * @return array|false
     */
    public function fetchOne(string $sql, array $params = [])
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }

    /**
     * Fetch single column value
     *
     * @param string $sql SQL query
     * @param array $params Query parameters
     * @return mixed
     */
    public function fetchColumn(string $sql, array $params = [])
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchColumn();
    }

    /**
     * Insert record
     *
     * @param string $table Table name
     * @param array $data Data to insert (column => value)
     * @return int Last insert ID
     */
    public function insert(string $table, array $data): int
    {
        $columns = array_keys($data);
        $values = array_values($data);

        $columnList = '`' . implode('`, `', $columns) . '`';
        $placeholders = implode(', ', array_fill(0, count($values), '?'));

        $sql = "INSERT INTO `$table` ($columnList) VALUES ($placeholders)";

        $this->query($sql, $values);

        return (int) self::$connection->lastInsertId();
    }

    /**
     * Update records
     *
     * @param string $table Table name
     * @param array $data Data to update (column => value)
     * @param string $where WHERE clause (e.g., 'id = ?')
     * @param array $whereParams WHERE clause parameters
     * @return int Number of affected rows
     */
    public function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $columns = array_keys($data);
        $values = array_values($data);

        $setClause = implode(', ', array_map(fn($col) => "`$col` = ?", $columns));

        $sql = "UPDATE `$table` SET $setClause WHERE $where";

        $params = array_merge($values, $whereParams);

        $stmt = $this->query($sql, $params);

        return $stmt->rowCount();
    }

    /**
     * Delete records
     *
     * @param string $table Table name
     * @param string $where WHERE clause (e.g., 'id = ?')
     * @param array $params WHERE clause parameters
     * @return int Number of affected rows
     */
    public function delete(string $table, string $where, array $params = []): int
    {
        $sql = "DELETE FROM `$table` WHERE $where";

        $stmt = $this->query($sql, $params);

        return $stmt->rowCount();
    }

    /**
     * Begin transaction
     *
     * @return bool
     */
    public function beginTransaction(): bool
    {
        return self::$connection->beginTransaction();
    }

    /**
     * Commit transaction
     *
     * @return bool
     */
    public function commit(): bool
    {
        return self::$connection->commit();
    }

    /**
     * Rollback transaction
     *
     * @return bool
     */
    public function rollBack(): bool
    {
        return self::$connection->rollBack();
    }

    /**
     * Get last insert ID
     *
     * @return string
     */
    public function lastInsertId(): string
    {
        return self::$connection->lastInsertId();
    }

    /**
     * Check if a record exists
     *
     * @param string $table Table name
     * @param string $where WHERE clause
     * @param array $params WHERE clause parameters
     * @return bool
     */
    public function exists(string $table, string $where, array $params = []): bool
    {
        $sql = "SELECT EXISTS(SELECT 1 FROM `$table` WHERE $where) as `exists`";
        $result = $this->fetchColumn($sql, $params);
        return (bool) $result;
    }

    /**
     * Count records
     *
     * @param string $table Table name
     * @param string $where WHERE clause (optional)
     * @param array $params WHERE clause parameters
     * @return int
     */
    public function count(string $table, string $where = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) FROM `$table`";

        if ($where) {
            $sql .= " WHERE $where";
        }

        return (int) $this->fetchColumn($sql, $params);
    }

    /**
     * Execute raw SQL statement
     *
     * @param string $sql SQL statement
     * @return bool
     */
    public function exec(string $sql): bool
    {
        try {
            self::$connection->exec($sql);
            return true;
        } catch (PDOException $e) {
            log_message("SQL execution failed: " . $e->getMessage(), 'error');
            return false;
        }
    }

    /**
     * Close database connection
     *
     * @return void
     */
    public function close(): void
    {
        self::$connection = null;
    }
}
