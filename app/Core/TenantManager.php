<?php
/**
 * MicroLend | Multi-Tenant Data Bridge
 * Bridge between the identification of the tenant and the institutional database.
 */
require_once dirname(__DIR__, 2) . '/config.php';

class TenantManager {
    private static $current_tenant = null;

    /**
     * Identify and load the tenant from Domain/Slug
     */
    public static function identify($slugOrId = null) {
        if (self::$current_tenant && $slugOrId === null) return self::$current_tenant;

        $db = get_db_connection();
        
        if ($slugOrId === null) {
            $slugOrId = get_current_tenant() ?? 'baliuag'; // Default to baliuag for dev
        }

        try {
            $stmt = $db->prepare("SELECT * FROM tenants WHERE slug = ? OR id = ? LIMIT 1");
            $stmt->execute([$slugOrId, $slugOrId]);
            $tenant = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($tenant) {
                // Parse JSON fields
                $tenant['branding'] = json_decode($tenant['branding'] ?? '[]', true);
                
                // Set default logo and color if missing
                $tenant['logo'] = $tenant['logo_url'] ?? '🏦';
                $tenant['color'] = $tenant['primary_color'] ?? '#0038FF';
                
                // Add default layout config if none exists in DB yet
                $tenant['layout_config'] = [
                    'home' => [
                        ['type' => 'hero', 'title' => 'Growing Dreams in ' . $tenant['name'], 'description' => 'Fast, transparent micro-credit for entrepreneurs.'],
                        ['type' => 'trust_bar'],
                        ['type' => 'loan_cards'],
                        ['type' => 'calculator'],
                        ['type' => 'cta', 'text' => 'Ready to build your future?']
                    ]
                ];

                self::$current_tenant = $tenant;
                return $tenant;
            }
        } catch (PDOException $e) {
            error_log("Tenant identification failed: " . $e->getMessage());
        }

        // Fallback for development if DB is empty or fails
        return [
            'id' => 1,
            'slug' => 'baliuag',
            'name' => 'Baliuag City Microfinance',
            'logo' => '🏦',
            'color' => '#0038FF',
            'phone' => '+63 32 123 4567',
            'address' => 'Baliuag Branch, Bulacan',
            'layout_config' => [
                'home' => [
                    ['type' => 'hero', 'title' => 'Growing Dreams in Baliuag', 'description' => 'Fast, transparent micro-credit for entrepreneurs.'],
                    ['type' => 'trust_bar'],
                    ['type' => 'loan_cards'],
                    ['type' => 'calculator'],
                    ['type' => 'cta', 'text' => 'Ready to build your future?']
                ]
            ]
        ];
    }

    /**
     * Fetch the JSON blocks for a specific page slug.
     */
    public static function getBlocksForPage($slug = 'home') {
        $tenant = self::identify();
        
        // Try to fetch from pages table first
        $db = get_db_connection();
        $stmt = $db->prepare("SELECT content FROM pages WHERE tenant_id = ? AND slug = ? AND status = 'published' LIMIT 1");
        $stmt->execute([$tenant['id'], $slug]);
        $page = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($page) {
            return json_decode($page['content'], true);
        }

        return $tenant['layout_config'][$slug] ?? [];
    }

    /**
     * Get all tenants (for platform admin)
     */
    public static function getAllTenants() {
        $db = get_db_connection();
        $stmt = $db->query("SELECT * FROM tenants ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
