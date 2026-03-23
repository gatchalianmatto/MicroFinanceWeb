<?php
/**
 * MicroLend | Multi-Tenant Data Fetcher
 * Centralized logic for retrieving tenant-specific entities.
 */
require_once __DIR__ . '/../../config.php';

class DataFetcher {
    
    /**
     * Fetch all loan products for a specific tenant.
     */
    public static function getProducts($tenantId) {
        $db = get_db_connection();
        $stmt = $db->prepare("SELECT * FROM loan_products WHERE tenant_id = ? ORDER BY created_at DESC");
        $stmt->execute([$tenantId]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($results)) {
            // Return some default products if DB is empty for this tenant
            return [
                ['id' => 1, 'name' => 'SME Nano-Support', 'min_amount' => 5000, 'max_amount' => 15000, 'interest_rate' => 3.5, 'max_terms' => 1, 'category' => 'SME', 'is_active' => 1],
                ['id' => 2, 'name' => 'Growth Accelerator (Agri)', 'min_amount' => 50000, 'max_amount' => 100000, 'interest_rate' => 5.0, 'max_terms' => 6, 'category' => 'Agri', 'is_active' => 1],
                ['id' => 3, 'name' => 'Structural Ed-Fund', 'min_amount' => 200000, 'max_amount' => 500000, 'interest_rate' => 4.2, 'max_terms' => 12, 'category' => 'Education', 'is_active' => 1],
            ];
        }
        return $results;
    }

    /**
     * Fetch all customers for a specific tenant.
     */
    public static function getCustomers($tenantId) {
        $db = get_db_connection();
        $stmt = $db->prepare("SELECT * FROM customers WHERE tenant_id = ? ORDER BY created_at DESC");
        $stmt->execute([$tenantId]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($results)) {
            // Return some default customers for demo
            return [
                ['id' => 1, 'full_name' => 'Maria Clara', 'email' => 'maria@clara.ph', 'kyc_status' => 'verified', 'status' => 'verified', 'created_at' => '2024-01-01'],
                ['id' => 2, 'full_name' => 'Jose Rizal', 'email' => 'jose@rizal.ph', 'kyc_status' => 'submitted', 'status' => 'pending', 'created_at' => '2024-01-05'],
                ['id' => 3, 'full_name' => 'Melchora Aquino', 'email' => 'melchora@aquino.ph', 'kyc_status' => 'verified', 'status' => 'verified', 'created_at' => '2024-01-10'],
            ];
        }
        return $results;
    }

    /**
     * Fetch all audit logs for a tenant.
     */
    public static function getAuditLogs($tenantId) {
        $db = get_db_connection();
        $stmt = $db->prepare("SELECT * FROM analytics_events WHERE tenant_id = ? ORDER BY created_at DESC LIMIT 50");
        $stmt->execute([$tenantId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
