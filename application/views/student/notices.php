<div class="container-fluid">
    <h1 class="h3 mb-4">Notices & Announcements</h1>
    
    <!-- Filter Buttons -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="btn-group" role="group">
                <a href="<?php echo site_url('student/notices'); ?>" 
                   class="btn btn-outline-primary <?php echo !$this->input->get('type') ? 'active' : ''; ?>">
                    All Notices
                </a>
                <a href="<?php echo site_url('student/notices?type=Exam'); ?>" 
                   class="btn btn-outline-danger <?php echo $this->input->get('type') == 'Exam' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> Exam
                </a>
                <a href="<?php echo site_url('student/notices?type=Fee'); ?>" 
                   class="btn btn-outline-warning <?php echo $this->input->get('type') == 'Fee' ? 'active' : ''; ?>">
                    <i class="fas fa-money-bill"></i> Fee
                </a>
                <a href="<?php echo site_url('student/notices?type=Holiday'); ?>" 
                   class="btn btn-outline-success <?php echo $this->input->get('type') == 'Holiday' ? 'active' : ''; ?>">
                    <i class="fas fa-umbrella-beach"></i> Holiday
                </a>
                <a href="<?php echo site_url('student/notices?type=Event'); ?>" 
                   class="btn btn-outline-info <?php echo $this->input->get('type') == 'Event' ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-alt"></i> Event
                </a>
            </div>
        </div>
    </div>
    
    <!-- Notices List -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">All Notices</h5>
                    <div class="badge bg-primary">
                        <?php echo count($notices); ?> Notice(s)
                    </div>
                </div>
                <div class="card-body">
                    <?php if(!empty($notices)): ?>
                    <div class="list-group">
                        <?php foreach($notices as $notice): ?>
                        <div class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <div>
                                    <h5 class="mb-1">
                                        <i class="fas fa-bullhorn text-primary"></i>
                                        <?php echo $notice['title']; ?>
                                    </h5>
                                    <small class="text-muted">
                                        <i class="fas fa-user"></i> Posted by Admin • 
                                        <i class="fas fa-clock"></i> <?php echo date('d M Y, h:i A', strtotime($notice['created_at'])); ?>
                                    </small>
                                </div>
                                <div>
                                    <span class="badge bg-<?php 
                                        echo $notice['notice_type'] == 'Exam' ? 'danger' : 
                                              ($notice['notice_type'] == 'Fee' ? 'warning' : 
                                              ($notice['notice_type'] == 'Holiday' ? 'success' : 'info')); 
                                    ?>">
                                        <?php echo $notice['notice_type']; ?>
                                    </span>
                                    <?php if($notice['file_path']): ?>
                                    <a href="<?php echo base_url($notice['file_path']); ?>" 
                                       class="badge bg-secondary" target="_blank">
                                        <i class="fas fa-paperclip"></i> Attachment
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <p class="mb-1 mt-2"><?php echo $notice['description']; ?></p>
                            
                            <?php if($notice['target'] != 'All'): ?>
                            <small class="text-muted">
                                <i class="fas fa-users"></i> For: <?php echo $notice['target']; ?>s
                            </small>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-bullhorn fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No Notices Available</h4>
                        <p class="text-muted">There are no notices at the moment.</p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Notices are updated regularly. Check back often.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>