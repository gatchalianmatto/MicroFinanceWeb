<?php
/**
 * MicroLend | Institutional Provisioning Logic
 * Cross-tenant CRUD for the Platform Owner (Developer).
 */
header('Content-Type: application/json');
require_once '../../config.php';

$action = $_GET['action'] ?? '';
$db = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 🚀 ACTION: LAUNCH NEW INSTITUTION
    if ($action === 'create') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        
        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Institutional Name is mandatory.']);
            exit;
        }

        try {
            $stmt = $db->prepare("INSERT INTO tenants (name, slug, status, created_at) VALUES (?, ?, 'trial', CURRENT_TIMESTAMP)");
            $stmt->execute([$name, $slug]);
            $newId = $db->lastInsertId();

            echo json_encode([
                'success' => true,
                'message' => "Successfully Launched Node: $name ($slug.microlend.com)",
                'node' => [
                    'id' => $newId,
                    'name' => $name,
                    'slug' => $slug,
                    'status' => 'trial'
                ]
            ]);
            $tenant_id = $db->lastInsertId();

            // 🔑 Step B: Authorize Lead Manager User
            $password_hash = password_hash($manager_password, PASSWORD_BCRYPT);
            $user_stmt = $db->prepare("INSERT INTO users (name, email, password_hash, role, tenant_id, unit_number, lease_start) VALUES (?, ?, ?, 'tenant', ?, ?, ?)");
            $user_stmt->execute([
                $manager_name, 
                $manager_email, 
                $password_hash, 
                $tenant_id, 
                $unit_number, 
                $lease_start ?: null
            ]);

            $db->commit();
            echo json_encode(['success' => true, 'message' => "Node [$name] deployed with Manager [$manager_email]."]);
        } catch (PDOException $e) {
            $db->rollBack();
            $msg = ($e->getCode() == 23000) ? "Deployment overlap: Email or Slug already exists." : $e->getMessage();
            echo json_encode(['success' => false, 'message' => $msg]);
        }
        exit;
    }

    // 🛑 ACTION: SUSPEND INSTITUTION
    if ($action === 'suspend') {
        $id = $_POST['id'] ?? null;
        if(!$id) {
            echo json_encode(['success' => false, 'message' => 'Target ID missing.']);
            exit;
        }

        try {
            $stmt = $db->prepare("UPDATE tenants SET status = 'suspended' WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode([
                'success' => true,
                'message' => "Institutional Node #$id has been Suspended."
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Suspension failed: ' . $e->getMessage()]);
        }
        exit;
    }
}
