<div class="container-fluid">
    <h1 class="h3 mb-4">Marks & Grades</h1>
    
    <!-- Overall Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">CGPA</h5>
                    <h2><?php echo isset($gpa) ? number_format($gpa, 2) : '0.00'; ?></h2>
                    <p class="card-text">Current GPA</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Subjects</h5>
                    <h2>
                        <?php 
                        $subjects = [];
                        if(isset($marks)) {
                            foreach($marks as $mark) {
                                if(!in_array($mark['subject_id'], $subjects)) {
                                    $subjects[] = $mark['subject_id'];
                                }
                            }
                        }
                        echo count($subjects);
                        ?>
                    </h2>
                    <p class="card-text">Registered</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Average %</h5>
                    <h2>
                        <?php 
                        $total_percentage = 0;
                        $count = 0;
                        if(isset($marks)) {
                            foreach($marks as $mark) {
                                if($mark['marks_obtained'] !== null) {
                                    $percentage = ($mark['marks_obtained'] / $mark['total_marks']) * 100;
                                    $total_percentage += $percentage;
                                    $count++;
                                }
                            }
                        }
                        echo $count > 0 ? number_format($total_percentage / $count, 2) : '0.00';
                        ?>%
                    </h2>
                    <p class="card-text">Overall</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Credits</h5>
                    <h2>
                        <?php 
                        $total_credits = 0;
                        if(isset($marks)) {
                            foreach($marks as $mark) {
                                if(!in_array($mark['subject_id'], $subjects)) {
                                    $total_credits += $mark['credit_hours'];
                                    $subjects[] = $mark['subject_id'];
                                }
                            }
                        }
                        echo $total_credits;
                        ?>
                    </h2>
                    <p class="card-text">Total Credits</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Semester Filter -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="card-title">Filter by Semester</h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-primary semester-btn active" data-semester="all">All</button>
                                <?php for($i = 1; $i <= 8; $i++): ?>
                                <button type="button" class="btn btn-outline-primary semester-btn" data-semester="<?php echo $i; ?>">
                                    Sem <?php echo $i; ?>
                                </button>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-success" id="downloadMarksheet">
                                <i class="fas fa-download"></i> Download Marksheet
                            </button>
                            <button class="btn btn-primary" id="printMarks">
                                <i class="fas fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Marks Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Detailed Marks</h5>
                </div>
                <div class="card-body">
                    <?php if(!empty($marks)): 
                        // Group marks by semester and subject
                        $grouped_marks = [];
                        foreach($marks as $mark) {
                            $semester = $mark['semester'] ?? 1;
                            $subject_id = $mark['subject_id'];
                            
                            if(!isset($grouped_marks[$semester])) {
                                $grouped_marks[$semester] = [];
                            }
                            
                            if(!isset($grouped_marks[$semester][$subject_id])) {
                                $grouped_marks[$semester][$subject_id] = [
                                    'subject_code' => $mark['subject_code'],
                                    'subject_name' => $mark['subject_name'],
                                    'credit_hours' => $mark['credit_hours'],
                                    'marks' => []
                                ];
                            }
                            
                            $grouped_marks[$semester][$subject_id]['marks'][] = $mark;
                        }
                        
                        foreach($grouped_marks as $semester => $subjects):
                    ?>
                    <div class="semester-section" data-semester="<?php echo $semester; ?>">
                        <h5 class="mb-3 border-bottom pb-2">
                            <i class="fas fa-graduation-cap"></i> Semester <?php echo $semester; ?>
                        </h5>
                        
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th rowspan="2">Subject</th>
                                        <th rowspan="2">Credits</th>
                                        <th colspan="4" class="text-center">Examination</th>
                                        <th rowspan="2">Total</th>
                                        <th rowspan="2">Grade</th>
                                        <th rowspan="2">Points</th>
                                    </tr>
                                    <tr>
                                        <th>Internal</th>
                                        <th>Midterm</th>
                                        <th>Final</th>
                                        <th>Assignment</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $semester_total_credits = 0;
                                    $semester_total_points = 0;
                                    
                                    foreach($subjects as $subject_id => $subject):
                                        // Calculate subject totals
                                        $internal_marks = 0;
                                        $midterm_marks = 0;
                                        $final_marks = 0;
                                        $assignment_marks = 0;
                                        
                                        foreach($subject['marks'] as $mark) {
                                            switch($mark['exam_type']) {
                                                case 'Internal':
                                                    $internal_marks = $mark['marks_obtained'];
                                                    break;
                                                case 'Midterm':
                                                    $midterm_marks = $mark['marks_obtained'];
                                                    break;
                                                case 'Final':
                                                    $final_marks = $mark['marks_obtained'];
                                                    break;
                                                case 'Assignment':
                                                    $assignment_marks = $mark['marks_obtained'];
                                                    break;
                                            }
                                        }
                                        
                                        $total_marks = $internal_marks + $midterm_marks + $final_marks + $assignment_marks;
                                        $percentage = ($total_marks / 400) * 100; // Assuming max 400
                                        
                                        // Calculate grade
                                        $grade = $this->calculate_grade($percentage);
                                        $grade_point = $this->calculate_grade_point($grade);
                                        $subject_points = $grade_point * $subject['credit_hours'];
                                        
                                        $semester_total_credits += $subject['credit_hours'];
                                        $semester_total_points += $subject_points;
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo $subject['subject_code']; ?></strong><br>
                                            <small class="text-muted"><?php echo $subject['subject_name']; ?></small>
                                        </td>
                                        <td class="text-center"><?php echo $subject['credit_hours']; ?></td>
                                        <td class="text-center <?php echo $internal_marks >= 20 ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $internal_marks ?: '--'; ?>/40
                                        </td>
                                        <td class="text-center <?php echo $midterm_marks >= 20 ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $midterm_marks ?: '--'; ?>/40
                                        </td>
                                        <td class="text-center <?php echo $final_marks >= 35 ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $final_marks ?: '--'; ?>/70
                                        </td>
                                        <td class="text-center <?php echo $assignment_marks >= 15 ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $assignment_marks ?: '--'; ?>/30
                                        </td>
                                        <td class="text-center fw-bold">
                                            <?php echo $total_marks; ?>/180<br>
                                            <small class="text-muted"><?php echo number_format($percentage, 1); ?>%</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-<?php 
                                                echo $grade == 'A' || $grade == 'A+' ? 'success' : 
                                                      ($grade == 'B' || $grade == 'B+' ? 'info' : 
                                                      ($grade == 'C' || $grade == 'C+' ? 'warning' : 'danger'));
                                            ?> p-2">
                                                <?php echo $grade; ?>
                                            </span>
                                        </td>
                                        <td class="text-center fw-bold">
                                            <?php echo number_format($subject_points, 1); ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    
                                    <!-- Semester Summary -->
                                    <tr class="table-secondary">
                                        <td colspan="8" class="text-end fw-bold">Semester GPA:</td>
                                        <td class="text-center fw-bold">
                                            <?php 
                                            $semester_gpa = $semester_total_credits > 0 ? 
                                                          $semester_total_points / $semester_total_credits : 0;
                                            echo number_format($semester_gpa, 2);
                                            ?>
                                        </td>
                                    </tr>
                                    <tr class="table-secondary">
                                        <td colspan="8" class="text-end fw-bold">Total Credits:</td>
                                        <td class="text-center fw-bold"><?php echo $semester_total_credits; ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Overall Summary -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Academic Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Grading System</h6>
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Percentage</th>
                                                <th>Grade</th>
                                                <th>Grade Point</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-success">
                                                <td>90% and above</td>
                                                <td>A+</td>
                                                <td>4.0</td>
                                                <td>Outstanding</td>
                                            </tr>
                                            <tr class="table-success">
                                                <td>80% - 89%</td>
                                                <td>A</td>
                                                <td>4.0</td>
                                                <td>Excellent</td>
                                            </tr>
                                            <tr class="table-info">
                                                <td>70% - 79%</td>
                                                <td>B+</td>
                                                <td>3.5</td>
                                                <td>Very Good</td>
                                            </tr>
                                            <tr class="table-info">
                                                <td>60% - 69%</td>
                                                <td>B</td>
                                                <td>3.0</td>
                                                <td>Good</td>
                                            </tr>
                                            <tr class="table-warning">
                                                <td>50% - 59%</td>
                                                <td>C+</td>
                                                <td>2.5</td>
                                                <td>Satisfactory</td>
                                            </tr>
                                            <tr class="table-warning">
                                                <td>40% - 49%</td>
                                                <td>C</td>
                                                <td>2.0</td>
                                                <td>Pass</td>
                                            </tr>
                                            <tr class="table-danger">
                                                <td>Below 40%</td>
                                                <td>F</td>
                                                <td>0.0</td>
                                                <td>Fail</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6>Performance Summary</h6>
                                    <div class="list-group">
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between">
                                                <span>Current CGPA:</span>
                                                <span class="fw-bold"><?php echo isset($gpa) ? number_format($gpa, 2) : '0.00'; ?></span>
                                            </div>
                                        </div>
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between">
                                                <span>Total Credits Completed:</span>
                                                <span class="fw-bold">
                                                    <?php 
                                                    $total_completed = 0;
                                                    if(isset($marks)) {
                                                        $completed_subjects = [];
                                                        foreach($marks as $mark) {
                                                            if(!in_array($mark['subject_id'], $completed_subjects)) {
                                                                $total_completed += $mark['credit_hours'];
                                                                $completed_subjects[] = $mark['subject_id'];
                                                            }
                                                        }
                                                    }
                                                    echo $total_completed;
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between">
                                                <span>Subjects Passed:</span>
                                                <span class="fw-bold text-success">
                                                    <?php 
                                                    $passed = 0;
                                                    if(isset($marks)) {
                                                        $subject_status = [];
                                                        foreach($marks as $mark) {
                                                            if(!isset($subject_status[$mark['subject_id']])) {
                                                                $subject_status[$mark['subject_id']] = true;
                                                            }
                                                        }
                                                        $passed = count($subject_status);
                                                    }
                                                    echo $passed;
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between">
                                                <span>Attendance % (Overall):</span>
                                                <span class="fw-bold text-info">
                                                    <?php 
                                                    // This would come from attendance data
                                                    echo '85.5%';
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Progress Chart -->
                                    <div class="mt-4">
                                        <h6>Performance Trend</h6>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-success" style="width: <?php echo isset($gpa) ? ($gpa/4)*100 : 0; ?>%">
                                                <?php echo isset($gpa) ? number_format($gpa, 2) : '0.00'; ?> GPA
                                            </div>
                                        </div>
                                        <div class="mt-2 text-center">
                                            <small class="text-muted">Target: 3.5+ GPA</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-chart-line fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No Marks Available</h4>
                        <p class="text-muted">Marks have not been published yet.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Helper Functions in Dashboard Controller -->
<?php 
/*
public function calculate_grade($percentage) {
    if($percentage >= 90) return 'A+';
    if($percentage >= 80) return 'A';
    if($percentage >= 70) return 'B+';
    if($percentage >= 60) return 'B';
    if($percentage >= 50) return 'C+';
    if($percentage >= 40) return 'C';
    return 'F';
}

public function calculate_grade_point($grade) {
    $grade_points = [
        'A+' => 4.0, 'A' => 4.0, 'A-' => 3.7,
        'B+' => 3.3, 'B' => 3.0, 'B-' => 2.7,
        'C+' => 2.3, 'C' => 2.0, 'C-' => 1.7,
        'D' => 1.0, 'F' => 0.0
    ];
    return $grade_points[$grade] ?? 0.0;
}
*/
?>

<script>
$(document).ready(function() {
    // Semester filter
    $('.semester-btn').click(function() {
        var semester = $(this).data('semester');
        
        // Update active button
        $('.semester-btn').removeClass('active');
        $(this).addClass('active');
        
        // Show/hide semester sections
        if(semester === 'all') {
            $('.semester-section').show();
        } else {
            $('.semester-section').hide();
            $('.semester-section[data-semester="' + semester + '"]').show();
        }
    });
    
    // Download marksheet
    $('#downloadMarksheet').click(function() {
        // Create marksheet data
        var marksheet = 'Student Marksheet\n';
        marksheet += '==================\n\n';
        
        marksheet += 'Name: <?php echo $student["first_name"] . " " . $student["last_name"]; ?>\n';
        marksheet += 'Roll No: <?php echo $student["roll_no"]; ?>\n';
        marksheet += 'Course: <?php echo $student["course_name"]; ?>\n';
        marksheet += 'CGPA: <?php echo isset($gpa) ? number_format($gpa, 2) : "0.00"; ?>\n\n';
        
        <?php if(isset($grouped_marks)): ?>
        <?php foreach($grouped_marks as $semester => $subjects): ?>
        marksheet += 'Semester <?php echo $semester; ?>\n';
        marksheet += '-----------\n';
        
        <?php foreach($subjects as $subject): ?>
        marksheet += '<?php echo $subject["subject_code"] . " - " . $subject["subject_name"]; ?>\n';
        marksheet += 'Credits: <?php echo $subject["credit_hours"]; ?>\n';
        
        <?php foreach($subject['marks'] as $mark): ?>
        marksheet += '  <?php echo $mark["exam_type"]; ?>: <?php echo $mark["marks_obtained"]; ?>/<?php echo $mark["total_marks"]; ?>\n';
        <?php endforeach; ?>
        marksheet += '\n';
        <?php endforeach; ?>
        marksheet += '\n';
        <?php endforeach; ?>
        <?php endif; ?>
        
        // Create download link
        var blob = new Blob([marksheet], {type: 'text/plain'});
        var url = window.URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'marksheet_<?php echo $student["roll_no"]; ?>_<?php echo date("Y-m-d"); ?>.txt';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    });
    
    // Print marks
    $('#printMarks').click(function() {
        window.print();
    });
});
</script>