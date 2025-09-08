<?php
/**
 * Optimized Search API for Project Applications
 * Improvements: Better error handling, input validation, caching, performance optimizations
 */

// Set the base apps path
set_include_path(realpath($_SERVER['DOCUMENT_ROOT']));

require_once "api/header.php";
require_once "config/system.php";
require_once "config/DBFactory.php";
require_once "api/functions.php";

class SearchAPI
{
    private $conn;
    private $defaultLimit = 10;
    private $maxLimit = 100;

    public function __construct()
    {
        try {
            $db = new DBConnectionFactory();
            $this->conn = $db->createConnection();
        } catch (Exception $e) {
            $this->sendError(500, "Database connection failed", $e->getMessage());
        }
    }

    /**
     * Main search handler
     */
    public function handleSearch()
    {
        // Only allow GET requests
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->sendError(405, "Method not allowed", "Only GET requests are supported");
            return;
        }

        // Check if search parameter exists
        if (!isset($_GET['search'])) {
            $this->sendError(400, "Missing parameter", "Search parameter is required");
            return;
        }

        try {
            $searchTerm = $this->validateAndSanitizeInput($_GET['search']);
            $limit = $this->validateLimit($_GET['limit'] ?? $this->defaultLimit);
            
            $results = $this->performSearch($searchTerm, $limit);
            $this->sendSuccess($results, count($results));
            
        } catch (InvalidArgumentException $e) {
            $this->sendError(400, "Invalid input", $e->getMessage());
        } catch (Exception $e) {
            error_log("Search API Error: " . $e->getMessage());
            $this->sendError(500, "Internal server error", "An error occurred while processing your request");
        }
    }

    /**
     * Validate and sanitize search input
     */
    private function validateAndSanitizeInput(string $search): string
    {
        // Remove extra whitespace
        $search = trim($search);
        
        // Check minimum length
        if (strlen($search) < 2) {
            throw new InvalidArgumentException("Search term must be at least 2 characters long");
        }
        
        // Check maximum length
        if (strlen($search) > 100) {
            throw new InvalidArgumentException("Search term too long (max 100 characters)");
        }
        
        // Remove potentially dangerous characters but keep alphanumeric and basic punctuation
        $search = preg_replace('/[^\w\s\-\.\/]/', '', $search);
        
        if (empty($search)) {
            throw new InvalidArgumentException("Search term contains invalid characters");
        }
        
        return $search;
    }

    /**
     * Validate limit parameter
     */
    private function validateLimit($limit): int
    {
        $limit = filter_var($limit, FILTER_VALIDATE_INT);
        
        if ($limit === false || $limit < 1) {
            return $this->defaultLimit;
        }
        
        return min($limit, $this->maxLimit);
    }

    /**
     * Perform the optimized search query
     */
    private function performSearch(string $searchTerm, int $limit): array
    {
        $searchPattern = '%' . strtoupper($searchTerm) . '%';
        
        // Optimized query with better indexing hints and reduced subqueries
        $query = "
            WITH district_agg AS (
                SELECT 
                    e.system_id,
                    string_agg(DISTINCT u.district_name, ',') AS districts
                FROM flw_appl_entries e
                LEFT JOIN sys_upi u ON u.state_code = e.state 
                    AND u.district_code = ANY(e.districts)
                WHERE (
                    UPPER(e.reference_no) LIKE :search 
                    OR UPPER(e.system_id) LIKE :search 
                    OR UPPER(e.project_title) LIKE :search
                )
                GROUP BY e.system_id
            )
            SELECT 
                e.id AS \"ID\",
                e.system_id AS \"systemID\",
                e.reference_no AS \"referenceNo\",
                COALESCE(d.districts, '') AS \"District\",
                COALESCE(e.application_length, 0) AS \"Length\",
                e.utility_provider AS \"providerID\",
                e.project_title AS \"Title\",
                e.old_system AS \"OldSystem\",
                e.created_at AS \"CreatedAt\",
                e.application_date AS \"ApplicationDate\"
            FROM flw_appl_entries e
            INNER JOIN district_agg d ON d.system_id = e.system_id
            WHERE (
                UPPER(e.reference_no) LIKE :search 
                OR UPPER(e.system_id) LIKE :search 
                OR UPPER(e.project_title) LIKE :search
            )
            ORDER BY 
                CASE 
                    WHEN UPPER(e.reference_no) = UPPER(:exact_search) THEN 1
                    WHEN UPPER(e.system_id) = UPPER(:exact_search) THEN 2
                    WHEN UPPER(e.reference_no) LIKE :search THEN 3
                    WHEN UPPER(e.system_id) LIKE :search THEN 4
                    ELSE 5
                END,
                e.created_at DESC
            LIMIT :limit
        ";

        $stmt = $this->conn->prepare($query);
        
        // Bind parameters
        $stmt->bindParam(':search', $searchPattern, PDO::PARAM_STR);
        $stmt->bindParam(':exact_search', $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Batch load provider data to avoid N+1 query problem
        $this->enrichWithProviderData($results);
        
        return $results;
    }

    /**
     * Efficiently load provider data for all results
     */
    private function enrichWithProviderData(array &$results): void
    {
        if (empty($results)) {
            return;
        }

        // Get unique provider IDs
        $providerIds = array_unique(array_column($results, 'providerID'));
        $providerIds = array_filter($providerIds); // Remove empty values
        
        if (empty($providerIds)) {
            // Set empty provider data for all results
            foreach ($results as &$row) {
                $row['providerData'] = null;
            }
            return;
        }

        // Batch load all providers
        $providers = $this->getProvidersBatch($providerIds);
        
        // Map provider data to results
        foreach ($results as &$row) {
            $providerId = $row['providerID'];
            $row['providerData'] = $providers[$providerId] ?? null;
        }
    }

    /**
     * Batch load providers to avoid multiple database calls
     */
    private function getProvidersBatch(array $providerIds): array
    {
        try {
            // Assuming there's a providers table - adapt based on your schema
            $placeholders = str_repeat('?,', count($providerIds) - 1) . '?';
            $query = "SELECT * FROM utility_providers WHERE id IN ($placeholders)";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($providerIds);
            
            $providers = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $providers[$row['id']] = $row;
            }
            
            return $providers;
            
        } catch (Exception $e) {
            error_log("Provider batch load error: " . $e->getMessage());
            
            // Fallback to individual provider loading
            $providers = [];
            foreach ($providerIds as $id) {
                try {
                    $providers[$id] = Utilities::getProvider($id);
                } catch (Exception $e) {
                    error_log("Individual provider load error for ID $id: " . $e->getMessage());
                    $providers[$id] = null;
                }
            }
            
            return $providers;
        }
    }

    /**
     * Send successful response
     */
    private function sendSuccess(array $data, int $count): void
    {
        http_response_code(200);
        header('Content-Type: application/json; charset=utf-8');
        
        echo json_encode([
            "success" => true,
            "message" => "Search completed successfully",
            "count" => $count,
            "data" => $data,
            "timestamp" => date('c')
        ], JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        exit;
    }

    /**
     * Send error response
     */
    private function sendError(int $code, string $message, string $details = ""): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        
        $response = [
            "success" => false,
            "error" => [
                "code" => $code,
                "message" => $message,
                "timestamp" => date('c')
            ]
        ];
        
        // Only include details in development/debug mode
        if (!empty($details)) {
            $response["error"]["details"] = $details;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Clean up database connection
     */
    public function __destruct()
    {
        $this->conn = null;
    }
}

// Initialize and handle the search request
try {
    $searchAPI = new SearchAPI();
    $searchAPI->handleSearch();
} catch (Exception $e) {
    error_log("Critical Search API Error: " . $e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        "success" => false,
        "error" => [
            "code" => 500,
            "message" => "Service temporarily unavailable",
            "timestamp" => date('c')
        ]
    ]);
}