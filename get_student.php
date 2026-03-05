<?php
include('includes/config.php');

// --- 1. Code to Fetch Students based on Class Selection ---
if(!empty($_POST["classid"])) {
    $cid = intval($_POST['classid']);
    
    if(!is_numeric($cid)) {
        echo "Invalid Class";
        exit;
    } else {
        $stmt = $dbh->prepare("SELECT StudentName, StudentId FROM tblstudents WHERE ClassId= :id ORDER BY StudentName");
        $stmt->execute(array(':id' => $cid));
        
        echo '<option value="">Select Student</option>';
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <option value="<?php echo htmlentities($row['StudentId']); ?>">
                <?php echo htmlentities($row['StudentName']); ?>
            </option>
            <?php
        }
    }
}

// --- 2. Code to Fetch Subjects and Input Fields for Marks ---
if(!empty($_POST["classid1"])) {
    $cid1 = intval($_POST['classid1']);
    
    if(!is_numeric($cid1)) {
        echo "Invalid Class";
        exit;
    } else {
        // Status 1 means the subject is active in that class combination
        $status = 1; 
        $stmt = $dbh->prepare("SELECT tblsubjects.SubjectName, tblsubjects.id 
                               FROM tblsubjectcombination 
                               JOIN tblsubjects ON tblsubjects.id = tblsubjectcombination.SubjectId 
                               WHERE tblsubjectcombination.ClassId = :cid 
                               AND tblsubjectcombination.status = :stts 
                               ORDER BY tblsubjects.SubjectName");
        $stmt->execute(array(':cid' => $cid1, ':stts' => $status));
        
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <div class="mb-3">
                <label class="form-label text-white-50 small text-uppercase">
                    <?php echo htmlentities($row['SubjectName']); ?>
                </label>
                <input type="number" name="marks[]" class="form-control" 
                       placeholder="Enter marks (0-100)" min="0" max="100" 
                       required autocomplete="off">
                <input type="hidden" name="subjectid[]" value="<?php echo htmlentities($row['id']); ?>">
            </div>
            <?php  
        }
    }
}

// --- 3. Duplicate Result Check (Prevents declaring result twice) ---
if(!empty($_POST["studclass"])) {
    $id = $_POST['studclass'];
    $dta = explode("$", $id);
    $classid = $dta[0];
    $studentid = $dta[1];

    $query = $dbh->prepare("SELECT StudentId, ClassId FROM tblresult WHERE StudentId=:sid AND ClassId=:cid");
    $query->bindParam(':sid', $studentid, PDO::PARAM_STR);
    $query->bindParam(':cid', $classid, PDO::PARAM_STR);
    $query->execute();

    if($query->rowCount() > 0) {
        echo "<div class='alert alert-danger mt-2'>
                <i class='bi bi-exclamation-triangle-fill me-2'></i>
                <strong>Notice:</strong> Result already declared for this student.
              </div>";
        // This jQuery snippet disables the main submit button on the parent page
        echo "<script>$('#submit').prop('disabled', true);</script>";
    } else {
        echo "<script>$('#submit').prop('disabled', false);</script>";
    }
}
?>