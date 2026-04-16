<?php
class request_function extends config {
    public $id;

    public function __construct($id) {
        parent::__construct(); // Initialize parent config
        $this->id = $id;
        
        // Validate ID
        if (!is_numeric($id) || $id <= 0) {
            throw new InvalidArgumentException('Invalid request ID provided');
        }
    }
    
    public function writeLog(string $user_id, string $action, string $details): void {
        try {
            $con = $this->con();
            $ip  = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $stmt = $con->prepare("INSERT INTO tbl_logs (user_id, action, details, ip_address, timestamp)
                                   VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$user_id, $action, $details, $ip]);
        } catch (Exception $e) {
            error_log("Audit log write failed: " . $e->getMessage());
        }
    }

    private function validateRequest() {
        try {
            $con = $this->con();
            $stmt = $con->prepare("SELECT id, status FROM tbl_request WHERE id = ?");
            $stmt->execute([$this->id]);
            $request = $stmt->fetch();
            
            if (!$request) {
                throw new Exception('Request not found with ID: ' . $this->id);
            }
            
            return $request;
        } catch (PDOException $e) {
            throw new Exception('Database error during validation: ' . $e->getMessage());
        }
    }

    public function pulled_item() {
        try {
            $request = $this->validateRequest();
            
            // Check if already pulled
            $con = $this->con();
            $stmt = $con->prepare("SELECT remarks2 FROM tbl_request WHERE id = ?");
            $stmt->execute([$this->id]);
            $current = $stmt->fetch();
            
            if ($current && $current['remarks2'] === 'PULLED') {
                throw new Exception('Document has already been pulled');
            }
            
            $stmt = $con->prepare("UPDATE tbl_request SET remarks = 'Document pulled for processing', remarks2 = 'PULLED', date_pulled = NOW() WHERE id = ?");
            $stmt->execute([$this->id]);
            
            if ($stmt->rowCount() === 0) {
                throw new Exception('No rows were updated. Request may not exist.');
            }
            
        } catch (PDOException $e) {
            throw new Exception('Database error during pulled operation: ' . $e->getMessage());
        }
    }

    public function filed_item() {
        try {
            $request = $this->validateRequest();
            
            // Check if already filed
            $con = $this->con();
            $stmt = $con->prepare("SELECT remarks3 FROM tbl_request WHERE id = ?");
            $stmt->execute([$this->id]);
            $current = $stmt->fetch();
            
            if ($current && $current['remarks3'] === 'FILED') {
                throw new Exception('Document has already been filed');
            }
            
            $stmt = $con->prepare("UPDATE tbl_request SET remarks = 'Document filed and archived', remarks3 = 'FILED', date_returned = NOW() WHERE id = ?");
            $stmt->execute([$this->id]);
            
            if ($stmt->rowCount() === 0) {
                throw new Exception('No rows were updated. Request may not exist.');
            }
            
        } catch (PDOException $e) {
            throw new Exception('Database error during filed operation: ' . $e->getMessage());
        }
    }

    public function scanned_item() {
        try {
            $request = $this->validateRequest();
            
            // Check if already scanned
            if ($request['status'] === 'SCANNED') {
                throw new Exception('Document has already been scanned');
            }
            
            $con = $this->con();
            $stmt = $con->prepare("UPDATE tbl_request SET remarks = 'Document scanned successfully', status = 'SCANNED', date_scanned = NOW() WHERE id = ?");
            $stmt->execute([$this->id]);
            
            if ($stmt->rowCount() === 0) {
                throw new Exception('No rows were updated. Request may not exist.');
            }
            
        } catch (PDOException $e) {
            throw new Exception('Database error during scanned operation: ' . $e->getMessage());
        }
    }

    public function delete_item(string $deleted_by = '') {
        try {
            $this->validateRequest();

            $con = $this->con();
            // Soft delete — preserves record for audit trail
            $stmt = $con->prepare("UPDATE tbl_request
                                   SET deleted_at = NOW(), deleted_by = ?
                                   WHERE id = ? AND deleted_at IS NULL");
            $stmt->execute([$deleted_by, $this->id]);

            if ($stmt->rowCount() === 0) {
                throw new Exception('No rows were updated. Request may not exist or is already deleted.');
            }

        } catch (PDOException $e) {
            throw new Exception('Database error during delete operation: ' . $e->getMessage());
        }
    }

}
?>