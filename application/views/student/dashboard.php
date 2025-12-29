<div class="container-fluid">
    <h1 class="h3 mb-4">Dashboard</h1>
    
    <!-- Welcome Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4>Welcome, <?php echo $student['first_name'] . ' ' . $student['last_name']; ?>!</h4>
                            <p class="mb-0">Roll No: <?php echo $student['roll_no']; ?> | 
                            Course: <?php echo $student['course_name']; ?> | 
                            Semester: <?php echo $student['semester']; ?> | 
                            Section: <?php echo $student['section']; ?></p>
                        </div>
                        <div>
                            <a href="<?php echo site_url('student/profile'); ?>" class="btn btn-light">
                                <i class="fas fa-user-edit"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards - Make them clickable -->
    <div class="row mb-4">
        <div class="col-md-3">
            <a href="<?php echo site_url('student/attendance'); ?>" class="text-decoration-none">
                <div class="card text-white bg-success hover-shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Attendance</h5>
                                <h2><?php echo isset($attendance_summary['percentage']) ? $attendance_summary['percentage'] : '0'; ?>%</h2>
                                <p class="card-text">Present: <?php echo isset($attendance_summary['present']) ? $attendance_summary['present'] : '0'; ?>/<?php echo isset($attendance_summary['total']) ? $attendance_summary['total'] : '0'; ?></p>
                            </div>
                            <i class="fas fa-calendar-check fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="card-footer bg-success bg-gradient border-0">
                        <small class="text-white">Click to view details <i class="fas fa-arrow-right"></i></small>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="<?php echo site_url('student/assignments'); ?>" class="text-decoration-none">
                <div class="card text-white bg-info hover-shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Assignments</h5>
                                <h2><?php echo isset($upcoming_assignments) ? count($upcoming_assignments) : '0'; ?></h2>
                                <p class="card-text">Upcoming</p>
                            </div>
                            <i class="fas fa-tasks fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="card-footer bg-info bg-gradient border-0">
                        <small class="text-white">Click to view assignments <i class="fas fa-arrow-right"></i></small>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="<?php echo site_url('student/fees'); ?>" class="text-decoration-none">
                <div class="card text-white bg-warning hover-shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Fees</h5>
                                <h2>
                                    <?php 
                                    if(isset($fees_summary['total_due'])) {
                                        echo number_format($fees_summary['total_due'], 2);
                                    } else {
                                        echo '0.00';
                                    }
                                    ?>
                                </h2>
                                <p class="card-text">Pending</p>
                            </div>
                            <i class="fas fa-money-bill-wave fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="card-footer bg-warning bg-gradient border-0">
                        <small class="text-white">Click to pay fees <i class="fas fa-arrow-right"></i></small>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="<?php echo site_url('student/library'); ?>" class="text-decoration-none">
                <div class="card text-white bg-danger hover-shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Library</h5>
                                <h2>
                                    <?php 
                                    if(isset($library_summary['issued'])) {
                                        echo $library_summary['issued'];
                                    } else {
                                        echo '0';
                                    }
                                    ?>
                                </h2>
                                <p class="card-text">Books Issued</p>
                            </div>
                            <i class="fas fa-book fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="card-footer bg-danger bg-gradient border-0">
                        <small class="text-white">Click to view library <i class="fas fa-arrow-right"></i></small>
                    </div>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Quick Actions Row -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 col-sm-4 mb-3">
                            <a href="<?php echo site_url('student/timetable'); ?>" class="btn btn-outline-primary w-100">
                                <i class="fas fa-clock fa-2x mb-2"></i><br>
                                Timetable
                            </a>
                        </div>
                        <div class="col-md-2 col-sm-4 mb-3">
                            <a href="<?php echo site_url('student/marks'); ?>" class="btn btn-outline-success w-100">
                                <i class="fas fa-chart-line fa-2x mb-2"></i><br>
                                Marks
                            </a>
                        </div>
                        <div class="col-md-2 col-sm-4 mb-3">
                            <a href="<?php echo site_url('student/notices'); ?>" class="btn btn-outline-info w-100">
                                <i class="fas fa-bullhorn fa-2x mb-2"></i><br>
                                Notices
                            </a>
                        </div>
                        <div class="col-md-2 col-sm-4 mb-3">
                            <a href="<?php echo site_url('student/assignments'); ?>" class="btn btn-outline-warning w-100">
                                <i class="fas fa-tasks fa-2x mb-2"></i><br>
                                Assignments
                            </a>
                        </div>
                        <div class="col-md-2 col-sm-4 mb-3">
                            <a href="<?php echo site_url('student/fees'); ?>" class="btn btn-outline-danger w-100">
                                <i class="fas fa-credit-card fa-2x mb-2"></i><br>
                                Pay Fees
                            </a>
                        </div>
                        <div class="col-md-2 col-sm-4 mb-3">
                            <a href="<?php echo site_url('student/library'); ?>" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-book-reader fa-2x mb-2"></i><br>
                                Library
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Marks & Notices -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Recent Marks</h5>
                    <a href="<?php echo site_url('student/marks'); ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if(!empty($recent_marks)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Exam</th>
                                    <th>Marks</th>
                                    <th>Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_marks as $mark): ?>
                                <tr>
                                    <td><?php echo isset($mark['subject_code']) ? $mark['subject_code'] : 'N/A'; ?></td>
                                    <td><?php echo isset($mark['exam_type']) ? $mark['exam_type'] : 'N/A'; ?></td>
                                    <td><?php echo isset($mark['marks_obtained']) ? $mark['marks_obtained'] : '0'; ?>/<?php echo isset($mark['total_marks']) ? $mark['total_marks'] : '100'; ?></td>
                                    <td><span class="badge bg-primary"><?php echo isset($mark['grade']) ? $mark['grade'] : 'N/A'; ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No marks recorded yet.</p>
                        <a href="<?php echo site_url('student/marks'); ?>" class="btn btn-outline-primary">Check Marks</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Recent Notices</h5>
                    <a href="<?php echo site_url('student/notices'); ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if(!empty($notices)): ?>
                    <div class="list-group">
                        <?php foreach($notices as $notice): ?>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?php echo isset($notice['title']) ? $notice['title'] : 'No Title'; ?></h6>
                                <small><?php echo isset($notice['created_at']) ? date('d M Y', strtotime($notice['created_at'])) : date('d M Y'); ?></small>
                            </div>
                            <p class="mb-1"><?php echo isset($notice['description']) ? substr($notice['description'], 0, 100) . '...' : 'No description'; ?></p>
                            <small class="badge bg-<?php echo isset($notice['notice_type']) && $notice['notice_type'] == 'Exam' ? 'danger' : (isset($notice['notice_type']) && $notice['notice_type'] == 'Fee' ? 'warning' : 'info'); ?>">
                                <?php echo isset($notice['notice_type']) ? $notice['notice_type'] : 'General'; ?>
                            </small>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No notices available.</p>
                        <a href="<?php echo site_url('student/notices'); ?>" class="btn btn-outline-primary">View Notices</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Upcoming Assignments -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Upcoming Assignments</h5>
                    <a href="<?php echo site_url('student/assignments'); ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if(!empty($upcoming_assignments)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Title</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($upcoming_assignments as $assignment): 
                                    $submitted = $this->db->where('assignment_id', $assignment['id'])
                                                         ->where('student_id', $this->session->userdata('user_id'))
                                                         ->count_all_results('assignment_submissions');
                                ?>
                                <tr>
                                    <td><?php echo isset($assignment['subject_name']) ? $assignment['subject_name'] : 'N/A'; ?></td>
                                    <td><?php echo isset($assignment['title']) ? $assignment['title'] : 'N/A'; ?></td>
                                    <td><?php echo isset($assignment['deadline']) ? date('d M Y H:i', strtotime($assignment['deadline'])) : 'N/A'; ?></td>
                                    <td>
                                        <?php if($submitted): ?>
                                        <span class="badge bg-success">Submitted</span>
                                        <?php else: ?>
                                        <span class="badge bg-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if(!$submitted): ?>
                                        <a href="<?php echo site_url('student/submit_assignment/' . $assignment['id']); ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-upload"></i> Submit
                                        </a>
                                        <?php else: ?>
                                        <span class="text-success"><i class="fas fa-check"></i> Submitted</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No upcoming assignments.</p>
                        <a href="<?php echo site_url('student/assignments'); ?>" class="btn btn-outline-primary">View Assignments</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add CSS for hover effects -->
<style>
    .hover-shadow {
        transition: all 0.3s ease;
    }
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    .card-footer {
        transition: all 0.3s ease;
    }
    .hover-shadow:hover .card-footer {
        background-color: rgba(255,255,255,0.1) !important;
    }
    .btn-outline-primary, .btn-outline-success, .btn-outline-info, 
    .btn-outline-warning, .btn-outline-danger, .btn-outline-secondary {
        transition: all 0.3s ease;
    }
    .btn-outline-primary:hover, .btn-outline-success:hover, .btn-outline-info:hover, 
    .btn-outline-warning:hover, .btn-outline-danger:hover, .btn-outline-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>

<!-- Add JavaScript for interactivity -->
<script>
    // Add loading animation to buttons
    document.querySelectorAll('a.btn').forEach(button => {
        button.addEventListener('click', function(e) {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            this.disabled = true;
            
            // Reset after 3 seconds if page doesn't load
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 3000);
        });
    });
    
    // Make notice items clickable
    document.querySelectorAll('.list-group-item-action').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Notice details will be shown in a modal. Implement modal functionality.');
        });
    });
</script>