<?php
class request_documents extends config {
    private $fullname;
    private $yeargraduated;
    private $lastenrolled;
    private $course;
    private $document_type;
    private $notes;
    private $requester_name;

    public function __construct($fullname, $yeargraduated, $lastenrolled, $course, $document_type = null, $notes = null) {
        parent::__construct();
        $this->fullname = trim($fullname);
        $this->yeargraduated = trim($yeargraduated);
        $this->lastenrolled = trim($lastenrolled);
        $this->course = trim($course);
        $this->document_type = $document_type ? trim($document_type) : null;
        $this->notes = $notes ? trim($notes) : null;
        $this->requester_name = $_SESSION['name'] ?? 'Unknown';
    }

    public function validate_input() {
        $errors = [];
        
        // Required field validation
        if (empty($this->fullname)) {
            $errors[] = 'Full name is required';
        }
        
        if (empty($this->course)) {
            $errors[] = 'Course selection is required';
        }
        
        // Optional field validation
        if (!empty($this->yeargraduated)) {
            $year = intval($this->yeargraduated);
            $current_year = date('Y');
            if ($year < 1950 || $year > $current_year) {
                $errors[] = 'Please enter a valid graduation year';
            }
        }
        
        // Validate document type if provided
        if (!empty($this->document_type)) {
            $valid_types = ['transcript', 'diploma', 'certificate', 'other'];
            if (!in_array($this->document_type, $valid_types)) {
                $errors[] = 'Invalid document type selected';
            }
        }
        
        return $errors;
    }

    public function process_request() {
        try {
            // Validate input first
            $validation_errors = $this->validate_input();
            if (!empty($validation_errors)) {
                throw new Exception(implode(', ', $validation_errors));
            }

            $con = $this->con();
            
            // Prepare SQL with new columns
            $sql = "INSERT INTO tbl_request (
                rname, 
                fullname, 
                year_graduated, 
                last_enrolled, 
                course, 
                document_type, 
                notes, 
                status, 
                remarks,
                request_date
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $con->prepare($sql);
            
            $result = $stmt->execute([
                $this->requester_name,
                $this->fullname,
                $this->yeargraduated ?: null,
                $this->lastenrolled ?: null,
                $this->course,
                $this->document_type,
                $this->notes,
                'PENDING',
                'Request submitted successfully'
            ]);
            
            if ($result) {
                // Log successful request
                error_log(sprintf(
                    '[DOCUMENT REQUEST] User: %s, Document: %s, Course: %s, Time: %s',
                    $this->requester_name,
                    $this->fullname,
                    $this->course,
                    date('Y-m-d H:i:s')
                ));
                
                return true;
            } else {
                throw new Exception('Failed to submit document request');
            }
            
        } catch (PDOException $e) {
            error_log('Database error in document request: ' . $e->getMessage());
            throw new Exception('Database error occurred. Please try again later.');
        } catch (Exception $e) {
            error_log('Error in document request process: ' . $e->getMessage());
            throw $e;
        }
    }
    
}
?>
