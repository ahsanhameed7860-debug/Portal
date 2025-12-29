<div class="container-fluid">
    <h1 class="h3 mb-4">Class Timetable</h1>
    
    <!-- Current Week Info -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">
                                <i class="fas fa-calendar-alt"></i> 
                                Timetable for Semester <?php echo $student['semester']; ?>, Section <?php echo $student['section']; ?>
                            </h5>
                            <p class="text-muted mb-0">
                                Course: <?php echo $student['course_name']; ?> | 
                                Week: <?php echo date('W'); ?> | 
                                Current Time: <span id="currentTime"></span>
                            </p>
                        </div>
                        <div>
                            <button class="btn btn-outline-primary" id="printTimetable">
                                <i class="fas fa-print"></i> Print
                            </button>
                            <button class="btn btn-outline-success" id="downloadTimetable">
                                <i class="fas fa-download"></i> Download
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Timetable -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <?php if(!empty($timetable)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered timetable-table">
                            <thead class="table-dark">
                                <tr>
                                    <th width="10%">Time/Day</th>
                                    <th width="18%">Monday</th>
                                    <th width="18%">Tuesday</th>
                                    <th width="18%">Wednesday</th>
                                    <th width="18%">Thursday</th>
                                    <th width="18%">Friday</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Define time slots
                                $time_slots = [
                                    '09:00-10:00', '10:00-11:00', '11:00-12:00',
                                    '12:00-13:00', '13:00-14:00', '14:00-15:00',
                                    '15:00-16:00', '16:00-17:00'
                                ];
                                
                                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                                
                                // Group timetable by day and time
                                $timetable_by_slot = [];
                                foreach($timetable as $slot) {
                                    $day = $slot['day'];
                                    $time_key = substr($slot['start_time'], 0, 5) . '-' . substr($slot['end_time'], 0, 5);
                                    $timetable_by_slot[$day][$time_key] = $slot;
                                }
                                
                                // Generate table rows
                                foreach($time_slots as $time_slot):
                                    list($start_time, $end_time) = explode('-', $time_slot);
                                ?>
                                <tr>
                                    <td class="text-center fw-bold bg-light">
                                        <?php echo $time_slot; ?>
                                    </td>
                                    
                                    <?php foreach($days as $day): 
                                        $has_class = false;
                                        $class_info = null;
                                        
                                        // Find class for this day and time slot
                                        foreach($timetable as $slot) {
                                            if($slot['day'] == $day && 
                                               substr($slot['start_time'], 0, 5) == $start_time) {
                                                $has_class = true;
                                                $class_info = $slot;
                                                break;
                                            }
                                        }
                                        
                                        if($has_class && $class_info):
                                    ?>
                                    <td class="timetable-cell <?php echo $this->is_current_class($class_info) ? 'current-class' : ''; ?>">
                                        <div class="class-info">
                                            <strong><?php echo $class_info['subject_name']; ?></strong>
                                            <div class="small text-muted">
                                                <i class="fas fa-chalkboard-teacher"></i> 
                                                <?php echo $class_info['teacher_name']; ?>
                                            </div>
                                            <div class="small">
                                                <i class="fas fa-door-open"></i> 
                                                Room: <?php echo $class_info['room_no']; ?>
                                            </div>
                                            <div class="small">
                                                <i class="fas fa-clock"></i> 
                                                <?php echo substr($class_info['start_time'], 0, 5); ?> - <?php echo substr($class_info['end_time'], 0, 5); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <?php else: ?>
                                    <td class="timetable-cell free-period">
                                        <div class="text-center text-muted py-3">
                                            <i class="fas fa-coffee fa-2x"></i><br>
                                            <small>Free Period</small>
                                        </div>
                                    </td>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Legend -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Legend</h6>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <span class="badge bg-primary p-2 me-2"></span>
                                            <small>Regular Class</small>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="badge bg-success p-2 me-2"></span>
                                            <small>Current/Next Class</small>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="badge bg-light border p-2 me-2"></span>
                                            <small>Free Period</small>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="badge bg-warning p-2 me-2"></span>
                                            <small>Lab/Practical</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Today's Classes -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-calendar-day"></i> 
                                        Today's Classes (<?php echo date('l, d M Y'); ?>)
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php 
                                    $today = date('l');
                                    $today_classes = array_filter($timetable, function($slot) use ($today) {
                                        return $slot['day'] == $today;
                                    });
                                    
                                    if(!empty($today_classes)):
                                    ?>
                                    <div class="row">
                                        <?php foreach($today_classes as $class): 
                                            $is_current = $this->is_current_class($class);
                                        ?>
                                        <div class="col-md-4 mb-3">
                                            <div class="card <?php echo $is_current ? 'border-success border-2' : ''; ?>">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <h6 class="card-title mb-0"><?php echo $class['subject_name']; ?></h6>
                                                            <small class="text-muted"><?php echo $class['teacher_name']; ?></small>
                                                        </div>
                                                        <?php if($is_current): ?>
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-play"></i> Now
                                                        </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="mt-2">
                                                        <small>
                                                            <i class="fas fa-clock"></i> 
                                                            <?php echo substr($class['start_time'], 0, 5); ?> - <?php echo substr($class['end_time'], 0, 5); ?>
                                                        </small><br>
                                                        <small>
                                                            <i class="fas fa-door-open"></i> 
                                                            Room: <?php echo $class['room_no']; ?>
                                                        </small>
                                                    </div>
                                                    <?php if($is_current): ?>
                                                    <div class="mt-2">
                                                        <div class="progress" style="height: 5px;">
                                                            <div class="progress-bar bg-success" 
                                                                 style="width: <?php echo $this->calculate_class_progress($class); ?>%"></div>
                                                        </div>
                                                        <small class="text-muted">
                                                            <?php echo $this->calculate_class_progress($class); ?>% completed
                                                        </small>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php else: ?>
                                    <div class="text-center py-3">
                                        <i class="fas fa-smile-beam fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No classes today!</h5>
                                        <p class="text-muted">Enjoy your day off.</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Timetable Not Available</h4>
                        <p class="text-muted">Timetable has not been published yet.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Helper Functions in Dashboard Controller -->
<?php 
// Add these methods to your Dashboard controller:
/*
public function is_current_class($class) {
    $current_time = time();
    $class_start = strtotime($class['start_time']);
    $class_end = strtotime($class['end_time']);
    
    return ($current_time >= $class_start && $current_time <= $class_end);
}

public function calculate_class_progress($class) {
    $current_time = time();
    $class_start = strtotime($class['start_time']);
    $class_end = strtotime($class['end_time']);
    
    if($current_time < $class_start) return 0;
    if($current_time > $class_end) return 100;
    
    $total_duration = $class_end - $class_start;
    $elapsed_time = $current_time - $class_start;
    
    return round(($elapsed_time / $total_duration) * 100);
}
*/
?>

<style>
.timetable-table {
    font-size: 0.9rem;
}
.timetable-cell {
    padding: 10px !important;
    vertical-align: middle !important;
    height: 100px;
}
.timetable-cell .class-info {
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.current-class {
    background-color: #d4edda !important;
    border: 2px solid #28a745 !important;
}
.free-period {
    background-color: #f8f9fa;
}
.class-info strong {
    color: #2c3e50;
    font-size: 0.95rem;
}
.class-info .small {
    font-size: 0.8rem;
}
</style>

<script>
$(document).ready(function() {
    // Update current time
    function updateCurrentTime() {
        var now = new Date();
        var timeString = now.toLocaleTimeString('en-US', {hour12: true});
        $('#currentTime').text(timeString);
    }
    updateCurrentTime();
    setInterval(updateCurrentTime, 1000);
    
    // Print timetable
    $('#printTimetable').click(function() {
        window.print();
    });
    
    // Download timetable
    $('#downloadTimetable').click(function() {
        // Create a CSV of timetable
        var csv = 'Day,Time,Subject,Teacher,Room\n';
        
        <?php if(!empty($timetable)): ?>
        <?php foreach($timetable as $class): ?>
        csv += '<?php echo $class["day"]; ?>,';
        csv += '<?php echo substr($class["start_time"], 0, 5) . "-" . substr($class["end_time"], 0, 5); ?>,';
        csv += '<?php echo addslashes($class["subject_name"]); ?>,';
        csv += '<?php echo addslashes($class["teacher_name"]); ?>,';
        csv += '<?php echo $class["room_no"]; ?>\n';
        <?php endforeach; ?>
        <?php endif; ?>
        
        // Create download link
        var blob = new Blob([csv], {type: 'text/csv'});
        var url = window.URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'timetable_sem<?php echo $student["semester"]; ?>_<?php echo date("Y-m-d"); ?>.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    });
    
    // Highlight current day
    var today = '<?php echo date("l"); ?>';
    $('th:contains("' + today + '")').addClass('table-success');
});
</script>