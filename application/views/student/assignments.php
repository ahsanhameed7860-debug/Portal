<div class="container-fluid">
    <h1 class="h3 mb-4">Assignments</h1>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total</h5>
                    <h2><?php echo isset($assignments) ? count($assignments) : 0; ?></h2>
                    <p class="card-text">All Assignments</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Submitted</h5>
                    <h2>
                        <?php 
                        $submitted = 0;
                        if(isset($submissions)) {
                            foreach($submissions as $sub) {
                                if($sub['status'] == 'submitted' || $sub['status'] == 'graded') {
                                    $submitted++;
                                }
                            }
                        }
                        echo $submitted;
                        ?>
                    </h2>
                    <p class="card-text">Completed</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Pending</h5>
                    <h2>
                        <?php 
                        $pending = 0;
                        if(isset($assignments)) {
                            foreach($assignments as $assign) {
                                $submitted = false;
                                if(isset($submissions)) {
                                    foreach($submissions as $sub) {
                                        if($sub['assignment_id'] == $assign['id']) {
                                            $submitted = true;
                                            break;
                                        }
                                    }
                                }
                                if(!$submitted && strtotime($assign['deadline']) > time()) {
                                    $pending++;
                                }
                            }
                        }
                        echo $pending;
                        ?>
                    </h2>
                    <p class="card-text">To Submit</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Overdue</h5>
                    <h2>
                        <?php 
                        $overdue = 0;
                        if(isset($assignments)) {
                            foreach($assignments as $assign) {
                                $submitted = false;
                                if(isset($submissions)) {
                                    foreach($submissions as $sub) {
                                        if($sub['assignment_id'] == $assign['id']) {
                                            $submitted = true;
                                            break;
                                        }
                                    }
                                }
                                if(!$submitted && strtotime($assign['deadline']) < time()) {
                                    $overdue++;
                                }
                            }
                        }
                        echo $overdue;
                        ?>
                    </h2>
                    <p class="card-text">Missed</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Assignments Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">All Assignments</h5>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-primary active filter-btn" data-filter="all">All</button>
                        <button type="button" class="btn btn-outline-success filter-btn" data-filter="submitted">Submitted</button>
                        <button type="button" class="btn btn-outline-warning filter-btn" data-filter="pending">Pending</button>
                        <button type="button" class="btn btn-outline-danger filter-btn" data-filter="overdue">Overdue</button>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(!empty($assignments)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover" id="assignmentsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Subject</th>
                                    <th>Title</th>
                                    <th>Teacher</th>
                                    <th>Given On</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Marks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($assignments as $index => $assignment): 
                                    // Check if submitted
                                    $submitted = false;
                                    $submission_data = null;
                                    $is_overdue = strtotime($assignment['deadline']) < time();
                                    
                                    if(isset($submissions)) {
                                        foreach($submissions as $sub) {
                                            if($sub['assignment_id'] == $assignment['id']) {
                                                $submitted = true;
                                                $submission_data = $sub;
                                                break;
                                            }
                                        }
                                    }
                                ?>
                                <tr class="assignment-row 
                                    <?php echo $submitted ? 'table-success' : ($is_overdue ? 'table-danger' : 'table-warning'); ?>"
                                    data-status="<?php echo $submitted ? 'submitted' : ($is_overdue ? 'overdue' : 'pending'); ?>">
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <strong><?php echo $assignment['subject_name']; ?></strong>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?php echo $assignment['title']; ?></div>
                                        <small class="text-muted"><?php echo substr($assignment['description'], 0, 50); ?>...</small>
                                        <?php if($assignment['file_path']): ?>
                                        <br>
                                        <a href="<?php echo base_url($assignment['file_path']); ?>" 
                                           class="badge bg-info text-decoration-none" target="_blank">
                                            <i class="fas fa-paperclip"></i> Assignment File
                                        </a>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $assignment['teacher_fname'] . ' ' . $assignment['teacher_lname']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($assignment['created_at'])); ?></td>
                                    <td>
                                        <?php echo date('d M Y H:i', strtotime($assignment['deadline'])); ?>
                                        <?php if($is_overdue): ?>
                                        <br><small class="text-danger">
                                            <i class="fas fa-exclamation-triangle"></i> Overdue
                                        </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($submitted): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Submitted
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo date('d M H:i', strtotime($submission_data['submitted_at'])); ?>
                                        </small>
                                        <?php elseif($is_overdue): ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times"></i> Missed
                                        </span>
                                        <?php else: ?>
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock"></i> Pending
                                        </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($submitted && $submission_data['marks_obtained'] !== null): ?>
                                        <span class="fw-bold">
                                            <?php echo $submission_data['marks_obtained']; ?>/<?php echo $assignment['total_marks']; ?>
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            <?php if($submission_data['feedback']): ?>
                                            <i class="fas fa-comment"></i> Feedback given
                                            <?php endif; ?>
                                        </small>
                                        <?php elseif($submitted): ?>
                                        <span class="badge bg-info">
                                            <i class="fas fa-hourglass-half"></i> Evaluating
                                        </span>
                                        <?php else: ?>
                                        <span class="text-muted">--</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if(!$submitted && !$is_overdue): ?>
                                        <a href="<?php echo site_url('student/submit_assignment/' . $assignment['id']); ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-upload"></i> Submit
                                        </a>
                                        <?php elseif($submitted): ?>
                                        <button class="btn btn-sm btn-info view-submission" 
                                                data-assignment-id="<?php echo $assignment['id']; ?>">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <?php else: ?>
                                        <span class="text-muted">Closed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-tasks fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No Assignments</h4>
                        <p class="text-muted">No assignments have been given yet.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- My Submissions -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">My Submissions</h5>
                </div>
                <div class="card-body">
                    <?php if(!empty($submissions)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Assignment</th>
                                    <th>Subject</th>
                                    <th>Submitted On</th>
                                    <th>File</th>
                                    <th>Marks</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($submissions as $submission): ?>
                                <tr>
                                    <td><?php echo $submission['title']; ?></td>
                                    <td><?php echo $submission['subject_name']; ?></td>
                                    <td><?php echo date('d M Y H:i', strtotime($submission['submitted_at'])); ?></td>
                                    <td>
                                        <a href="<?php echo base_url($submission['submission_file']); ?>" 
                                           class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </td>
                                    <td>
                                        <?php if($submission['marks_obtained'] !== null): ?>
                                        <span class="fw-bold text-success">
                                            <?php echo $submission['marks_obtained']; ?>/100
                                        </span>
                                        <?php else: ?>
                                        <span class="text-muted">--</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $submission['status'] == 'graded' ? 'success' : 
                                                  ($submission['status'] == 'late' ? 'warning' : 'primary');
                                        ?>">
                                            <?php echo ucfirst($submission['status']); ?>
                                        </span>
                                        <?php if($submission['feedback']): ?>
                                        <br>
                                        <small class="text-muted" title="<?php echo $submission['feedback']; ?>">
                                            <i class="fas fa-comment"></i> Feedback
                                        </small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No submissions yet.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Submission Modal -->
<div class="modal fade" id="submissionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submission Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="submissionDetails">
                <!-- Content loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Filter assignments
    $('.filter-btn').click(function() {
        var filter = $(this).data('filter');
        
        // Update active button
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        // Show/hide rows
        if(filter === 'all') {
            $('.assignment-row').show();
        } else {
            $('.assignment-row').hide();
            $('.assignment-row[data-status="' + filter + '"]').show();
        }
    });
    
    // View submission details
    $('.view-submission').click(function() {
        var assignmentId = $(this).data('assignment-id');
        
        // Load submission details via AJAX
        $.ajax({
            url: '<?php echo site_url("student/dashboard/get_submission/"); ?>' + assignmentId,
            method: 'GET',
            success: function(response) {
                $('#submissionDetails').html(response);
                $('#submissionModal').modal('show');
            },
            error: function() {
                $('#submissionDetails').html('<div class="alert alert-danger">Error loading submission details.</div>');
                $('#submissionModal').modal('show');
            }
        });
    });
    
    // Sort table by deadline
    $('#assignmentsTable').DataTable({
        order: [[5, 'asc']], // Sort by deadline column (index 5)
        pageLength: 10,
        responsive: true
    });
});
</script>