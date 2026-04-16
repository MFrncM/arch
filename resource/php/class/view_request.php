<?php

class view_request extends config {
    // Helper function to format date
    private function formatDateTime($datetime) {
        if (!$datetime || $datetime == "0000-00-00 00:00:00") return "";
        $dt = new DateTime($datetime);
        return $dt->format('F j, Y g:ia'); // Example: August 14, 2025 3:40pm
    }

    public function view_requests() {
        $con = $this->con();
        $stmt = $con->prepare("SELECT * FROM tbl_request WHERE status = 'PENDING' AND deleted_at IS NULL");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<table class='table table-bordered table-sm table-striped' id='myTable'>";
        echo "<thead class='table-light'>";
        echo "<tr>";
        echo "<th class='text-center th_text'>ID</th>";
        echo "<th class='text-center th_text'>Requested By</th>";
        echo "<th class='text-center th_text'>Full Name</th>";
        echo "<th class='text-center th_text'>Year Graduated</th>";
        echo "<th class='text-center th_text'>Last Enrolled</th>";
        echo "<th class='text-center th_text'>Course</th>";
        echo "<th class='text-center th_text'>Date Requested</th>";
        echo "<th class='text-center th_text'>Date Pulled</th>";
        echo "<th class='text-center th_text'>Date Returned</th>";
        echo "<th class='text-center th_text'>Status</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        foreach ($result as $row) {
            $e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
            echo "<tr>";
            echo "<td class='text-center td_text'>" . $e($row['id']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['rname']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['fullname']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['year_graduated']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['last_enrolled']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['course']) . "</td>";
            echo "<td class='text-center td_text'> <div class='td_requested'>" . $this->formatDateTime($row['timestamp']) . "</div></td>";
            echo "<td class='text-center td_text'> <div class='td_pulled'>" . $this->formatDateTime($row['date_pulled']) . "</div></td>";
            echo "<td class='text-center td_text'> <div class='td_returned'>" . $this->formatDateTime($row['date_returned']) . "</div></td>";
            echo "<td class='text-center td_text'>" . $e($row['remarks']) . "</td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
    }

    public function view_scanned() {
        $con = $this->con();
        $stmt = $con->prepare("SELECT * FROM tbl_request WHERE status = 'SCANNED' AND deleted_at IS NULL ORDER BY id DESC");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<table class='table table-bordered table-sm table-striped' id='myTable2'>";
        echo "<thead class='table-light'>";
        echo "<tr>";
        echo "<th class='text-center th_text'>ID</th>";
        echo "<th class='text-center th_text'>Requested By</th>";
        echo "<th class='text-center th_text'>Full Name</th>";
        echo "<th class='text-center th_text'>Year Graduated</th>";
        echo "<th class='text-center th_text'>Last Enrolled</th>";
        echo "<th class='text-center th_text'>Course</th>";
        echo "<th class='text-center th_text'>Date Requested</th>";
        echo "<th class='text-center th_text'>Date Pulled</th>";
        echo "<th class='text-center th_text'>Date Returned</th>";
        echo "<th class='text-center th_text'>Date Scanned</th>";
        echo "<th class='text-center th_text'>Status</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        foreach ($result as $row) {
            $e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
            echo "<tr>";
            echo "<td class='text-center td_text'>" . $e($row['id']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['rname']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['fullname']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['year_graduated']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['last_enrolled']) . "</td>";
            echo "<td class='text-center td_text'>" . $e($row['course']) . "</td>";
            echo "<td class='text-center td_text'><div class='td_requested'>" . $this->formatDateTime($row['timestamp']) . "</div></td>";
            echo "<td class='text-center td_text'><div class='td_pulled'>" . $this->formatDateTime($row['date_pulled']) . "</div></td>";
            echo "<td class='text-center td_text'><div class='td_returned'>" . $this->formatDateTime($row['date_returned']) . "</div></td>";
            echo "<td class='text-center td_text'><div class='td_scanned'>" . $this->formatDateTime($row['date_scanned']) . "</div></td>";
            echo "<td class='text-center td_text'>" . $e($row['remarks']) . "</td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
    }
}
?>