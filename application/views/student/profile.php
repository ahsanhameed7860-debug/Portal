<div class="container-fluid">
    <h1 class="h3 mb-4">My Profile</h1>
    
    <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-4">
            <!-- Profile Card -->
            <div class="card">
                <div class="card-body text-center">
                    <?php if(!empty($student['photo'])): ?>
                    <img src="<?php echo base_url($student['photo']); ?>" 
                         class="rounded-circle mb-3" 
                         width="150" height="150" 
                         alt="Profile Photo">
                    <?php else: ?>
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width:150px; height:150px;">
                        <i class="fas fa-user fa-4x text-secondary"></i>
                    </div>
                    <?php endif; ?>
                    
                    <h4><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></h4>
                    <p class="text-muted"><?php echo $student['email']; ?></p>
                    
                    <div class="mt-3">
                        <span class="badge bg-primary"><?php echo $student['student_id']; ?></span>
                        <span class="badge bg-success"><?php echo $student['roll_no']; ?></span>
                    </div>
                    
                    <hr>
                    <p>
                        <i class="fas fa-graduation-cap"></i> 
                        <?php echo $student['course_name']; ?>
                    </p>
                    <p>
                        <i class="fas fa-calendar"></i> 
                        Semester <?php echo $student['semester']; ?> | Section <?php echo $student['section']; ?>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <!-- Edit Profile Form -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Profile Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo site_url('student/profile'); ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="first_name" 
                                       value="<?php echo $student['first_name']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="last_name" 
                                       value="<?php echo $student['last_name']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?php echo $student['email']; ?>" disabled>
                                <small class="text-muted">Email cannot be changed</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" name="mobile" 
                                       value="<?php echo $student['mobile']; ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" name="dob" 
                                       value="<?php echo $student['dob']; ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-control" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?php echo $student['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $student['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo $student['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Student ID</label>
                                <input type="text" class="form-control" value="<?php echo $student['student_id']; ?>" disabled>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Father's Name</label>
                                <input type="text" class="form-control" name="father_name" 
                                       value="<?php echo $student['father_name']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mother's Name</label>
                                <input type="text" class="form-control" name="mother_name" 
                                       value="<?php echo $student['mother_name']; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2"><?php echo $student['address']; ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" name="city" 
                                       value="<?php echo $student['city']; ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" class="form-control" name="state" 
                                       value="<?php echo $student['state']; ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" class="form-control" name="pincode" 
                                       value="<?php echo $student['pincode']; ?>">
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                            <a href="<?php echo site_url('student/dashboard'); ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Account Information -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Account Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Roll No:</strong> <?php echo $student['roll_no']; ?></p>
                            <p><strong>Course:</strong> <?php echo $student['course_name']; ?></p>
                            <p><strong>Admission Date:</strong> <?php echo date('d M Y', strtotime($student['admission_date'])); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Status:</strong> 
                                <span class="badge bg-<?php echo $student['status'] == 'active' ? 'success' : 'danger'; ?>">
                                    <?php echo ucfirst($student['status']); ?>
                                </span>
                            </p>
                            <p><strong>Last Login:</strong> 
                                <?php echo $student['last_login'] ? date('d M Y H:i', strtotime($student['last_login'])) : 'Never'; ?>
                            </p>
                            <p><strong>Member Since:</strong> <?php echo date('d M Y', strtotime($student['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>