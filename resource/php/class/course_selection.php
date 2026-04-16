<?php
class course_selection extends config {
    public function view_course() {
        $con = $this->con();
        $stmt = $con->prepare("SELECT * FROM tbl_courseschool WHERE status = 'Active'");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($result as $row) {
            echo "<option value='" . $row['course'] . "'>" . $row['course'] . "</option>";
        }
    }
}
?>