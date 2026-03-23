<?php
/**
 * MicroLend SaaS Core Models
 * PHP 8.2+ 
 */

namespace App\Models;

/**
 * TENANT MODEL
 */
class Tenant {
    public int $id;
    public string $name;
    public string $slug;
    public string $domain;
    public string $primary_color;
    public string $secondary_color;
    public string $font_family;

    public static function findByHost(string $host) {
        // Logic to find tenant by custom domain or subdomain
        // SELECT * FROM tenants WHERE domain = :host OR slug = :subdomain
        return new self(); 
    }
}

/**
 * USER MODEL (RBAC)
 */
class User {
    public int $id;
    public int $tenant_id;
    public string $role; // owner, admin, editor

    public function hasPermission(string $action): bool {
        $permissions = [
            'owner' => ['manage_users', 'edit_branding', 'edit_content', 'delete_tenant'],
            'admin' => ['edit_branding', 'edit_content', 'manage_applications'],
            'editor' => ['edit_content', 'view_analytics']
        ];
        return in_array($action, $permissions[$this->role] ?? []);
    }
}

/**
 * PAGE MODEL (CMS)
 */
class Page {
    public int $tenant_id;
    public string $slug;
    public string $status; // draft, published

    public static function query($tenant_id) {
        // Force tenant isolation in every query
        // SELECT * FROM pages WHERE tenant_id = :tenant_id
    }
}

/**
 * LOAN PRODUCT MODEL
 */
class LoanProduct {
    public int $id;
    public int $tenant_id;
    public string $name;
    public float $min_amount;
    public float $max_amount;
    public float $interest_rate;
    public array $requirements; // Cast from JSON

    public static function forTenant($tenant_id) {
        // SELECT * FROM loan_products WHERE tenant_id = :tenant_id
    }
}

/**
 * SECTION MODEL (MODULAR CMS)
 */
class Section {
    public int $page_id;
    public string $type; // hero, faq, loan_grid
    public array $content; // Re-hydrated from JSON
    public int $order_index;
}
