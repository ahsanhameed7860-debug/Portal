<div class="container-fluid">
    <h1 class="h3 mb-4">Attendance Record</h1>
    
    <!-- Attendance Summary -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Present</h5>
                    <h2><?php echo isset($summary['present']) ? $summary['present'] : 0; ?></h2>
                    <p class="card-text">Days attended</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Absent</h5>
                    <h2><?php echo isset($summary['absent']) ? $summary['absent'] : 0; ?></h2>
                    <p class="card-text">Days missed</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Leave</h5>
                    <h2><?php echo isset($summary['leave']) ? $summary['leave'] : 0; ?></h2>
                    <p class="card-text">Approved leaves</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Percentage</h5>
                    <h2><?php echo isset($summary['percentage']) ? number_format($summary['percentage'], 1) : '0.0'; ?>%</h2>
                    <p class="card-text">Overall attendance</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Month Selector -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h5 class="card-title mb-0">Select Month & Year</h5>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-5">
                                    <select class="form-control" id="selectMonth">
                                        <option value="1" <?php echo date('n') == 1 ? 'selected' : ''; ?>>January</option>
                                        <option value="2" <?php echo date('n') == 2 ? 'selected' : ''; ?>>February</option>
                                        <option value="3" <?php echo date('n') == 3 ? 'selected' : ''; ?>>March</option>
                                        <option value="4" <?php echo date('n') == 4 ? 'selected' : ''; ?>>April</option>
                                        <option value="5" <?php echo date('n') == 5 ? 'selected' : ''; ?>>May</option>
                                        <option value="6" <?php echo date('n') == 6 ? 'selected' : ''; ?>>June</option>
                                        <option value="7" <?php echo date('n') == 7 ? 'selected' : ''; ?>>July</option>
                                        <option value="8" <?php echo date('n') == 8 ? 'selected' : ''; ?>>August</option>
                                        <option value="9" <?php echo date('n') == 9 ? 'selected' : ''; ?>>September</option>
                                        <option value="10" <?php echo date('n') == 10 ? 'selected' : ''; ?>>October</option>
                                        <option value="11" <?php echo date('n') == 11 ? 'selected' : ''; ?>>November</option>
                                        <option value="12" <?php echo date('n') == 12 ? 'selected' : ''; ?>>December</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <select class="form-control" id="selectYear">
                                        <?php for($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                                        <option value="<?php echo $y; ?>" <?php echo date('Y') == $y ? 'selected' : ''; ?>>
                                            <?php echo $y; ?>
                                        </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary w-100" id="loadAttendance">
                                        <i class="fas fa-search"></i> Load
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Attendance Calendar -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Monthly View</h5>
                    <div>
                        <button class="btn btn-sm btn-outline-primary" id="prevMonth">
                            <i class="fas fa-chevron-left"></i> Previous
                        </button>
                        <button class="btn btn-sm btn-outline-primary" id="nextMonth">
                            Next <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="attendanceCalendar">
                        <!-- Calendar will be loaded via JavaScript -->
                        <div class="text-center py-5">
                            <i class="fas fa-spinner fa-spin fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Loading calendar...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Detailed Attendance Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Detailed Attendance</h5>
                </div>
                <div class="card-body">
                    <?php if(!empty($attendance)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover" id="attendanceTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Subject</th>
                                    <th>Teacher</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Marked By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($attendance as $record): ?>
                                <tr class="<?php 
                                    echo $record['status'] == 'Present' ? 'table-success' : 
                                         ($record['status'] == 'Absent' ? 'table-danger' : 'table-warning');
                                ?>">
                                    <td>
                                        <?php echo date('d M Y', strtotime($record['date'])); ?>
                                    </td>
                                    <td>
                                        <?php echo date('l', strtotime($record['date'])); ?>
                                    </td>
                                    <td>
                                        <strong><?php echo $record['subject_code']; ?></strong><br>
                                        <small class="text-muted"><?php echo $record['subject_name']; ?></small>
                                    </td>
                                    <td>
                                        <?php echo $record['teacher_fname'] . ' ' . $record['teacher_lname']; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $record['status'] == 'Present' ? 'success' : 
                                                 ($record['status'] == 'Absent' ? 'danger' : 'warning');
                                        ?> p-2">
                                            <?php echo $record['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo $record['remarks'] ?: '--'; ?>
                                    </td>
                                    <td>
                                        <?php echo $record['marked_by'] ? 'Teacher' : 'System'; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Subject-wise Summary -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Subject-wise Attendance</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <?php 
                                        // Calculate subject-wise attendance
                                        $subject_stats = [];
                                        foreach($attendance as $record) {
                                            $subject_id = $record['subject_id'];
                                            if(!isset($subject_stats[$subject_id])) {
                                                $subject_stats[$subject_id] = [
                                                    'name' => $record['subject_name'],
                                                    'code' => $record['subject_code'],
                                                    'total' => 0,
                                                    'present' => 0
                                                ];
                                            }
                                            $subject_stats[$subject_id]['total']++;
                                            if($record['status'] == 'Present') {
                                                $subject_stats[$subject_id]['present']++;
                                            }
                                        }
                                        
                                        foreach($subject_stats as $subject):
                                            $percentage = $subject['total'] > 0 ? 
                                                         ($subject['present'] / $subject['total']) * 100 : 0;
                                        ?>
                                        <div class="col-md-4 mb-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title"><?php echo $subject['code']; ?></h6>
                                                    <p class="card-text small text-muted"><?php echo $subject['name']; ?></p>
                                                    
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Present:</span>
                                                        <span class="fw-bold"><?php echo $subject['present']; ?>/<?php echo $subject['total']; ?></span>
                                                    </div>
                                                    
                                                    <div class="progress" style="height: 8px;">
                                                        <div class="progress-bar bg-<?php 
                                                            echo $percentage >= 75 ? 'success' : 
                                                                 ($percentage >= 60 ? 'warning' : 'danger');
                                                        ?>" style="width: <?php echo $percentage; ?>%"></div>
                                                    </div>
                                                    
                                                    <div class="text-center mt-2">
                                                        <span class="fw-bold <?php 
                                                            echo $percentage >= 75 ? 'text-success' : 
                                                                 ($percentage >= 60 ? 'text-warning' : 'text-danger');
                                                        ?>">
                                                            <?php echo number_format($percentage, 1); ?>%
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No Attendance Records</h4>
                        <p class="text-muted">No attendance records found for the selected period.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Legend -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h6>Attendance Legend</h6>
                <div class="row">
                    <div class="col-md-3">
                        <span class="badge bg-success p-2 me-2"></span>
                        <small>Present (P)</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-danger p-2 me-2"></span>
                        <small>Absent (A)</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-warning p-2 me-2"></span>
                        <small>Leave (L)</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-secondary p-2 me-2"></span>
                        <small>Holiday (H)</small>
                    </div>
                </div>
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> 
                        Minimum attendance required: 75% to be eligible for exams.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var currentMonth = <?php echo date('n'); ?>;
    var currentYear = <?php echo date('Y'); ?>;
    
    // Load attendance calendar
    function loadCalendar(month, year) {
        $('#attendanceCalendar').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x text-muted mb-3"></i><p class="text-muted">Loading calendar...</p></div>');
        
        $.ajax({
            url: '<?php echo site_url("student/dashboard/get_attendance_calendar"); ?>',
            method: 'POST',
            data: {
                month: month,
                year: year,
                student_id: '<?php echo $this->session->userdata("user_id"); ?>'
            },
            success: function(response) {
                $('#attendanceCalendar').html(response);
            },
            error: function() {
                $('#attendanceCalendar').html('<div class="alert alert-danger">Error loading calendar.</div>');
            }
        });
    }
    
    // Initial load
    loadCalendar(currentMonth, currentYear);
    
    // Month navigation
    $('#prevMonth').click(function() {
        currentMonth--;
        if(currentMonth < 1) {
            currentMonth = 12;
            currentYear--;
        }
        $('#selectMonth').val(currentMonth);
        $('#selectYear').val(currentYear);
        loadCalendar(currentMonth, currentYear);
    });
    
    $('#nextMonth').click(function() {
        currentMonth++;
        if(currentMonth > 12) {
            currentMonth = 1;
            currentYear++;
        }
        $('#selectMonth').val(currentMonth);
        $('#selectYear').val(currentYear);
        loadCalendar(currentMonth, currentYear);
    });
    
    // Load button
    $('#loadAttendance').click(function() {
        currentMonth = $('#selectMonth').val();
        currentYear = $('#selectYear').val();
        loadCalendar(currentMonth, currentYear);
        
        // Reload page with selected month/year
        window.location.href = '<?php echo site_url("student/attendance"); ?>?month=' + currentMonth + '&year=' + currentYear;
    });
    
    // Initialize DataTable
    $('#attendanceTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 20,
        responsive: true
    });
    
    // Print attendance
    $('#printAttendance').click(function() {
        window.print();
    });
});

// Add this CSS for calendar
<style>
.calendar {
    width: 100%;
}
.calendar-header {
    background-color: #f8f9fa;
    padding: 10px;
    text-align: center;
    font-weight: bold;
}
.calendar-day {
    padding: 10px;
    border: 1px solid #dee2e6;
    height: 100px;
    vertical-align: top;
}
.calendar-day-header {
    background-color: #e9ecef;
    font-weight: bold;
    text-align: center;
    padding: 5px;
}
.day-number {
    font-size: 0.9em;
    margin-bottom: 5px;
}
.attendance-status {
    font-size: 0.8em;
    padding: 2px 5px;
    border-radius: 3px;
    margin-bottom: 2px;
}
.status-present { background-color: #d4edda; color: #155724; }
.status-absent { background-color: #f8d7da; color: #721c24; }
.status-leave { background-color: #fff3cd; color: #856404; }
.status-holiday { background-color: #e2e3e5; color: #383d41; }
.today {
    background-color: #e3f2fd !important;
    border: 2px solid #2196f3 !important;
}
</style>
</script>