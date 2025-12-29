<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration - Student Portal</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }
        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        .register-body {
            padding: 30px;
        }
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .section-title {
            color: #667eea;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .required::after {
            content: " *";
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="register-card">
                    <div class="register-header">
                        <h2><i class="fas fa-user-graduate"></i> Student Registration</h2>
                        <p class="mb-0">Create your student account</p>
                    </div>
                    
                    <div class="register-body">
                        <?php if(isset($error) && !empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(validation_errors()): ?>
                        <div class="alert alert-danger">
                            <?php echo validation_errors(); ?>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="<?php echo site_url('auth/student_register'); ?>">
                            
                            <!-- Personal Information -->
                            <div class="form-section">
                                <h4 class="section-title"><i class="fas fa-user"></i> Personal Information</h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required">Student ID</label>
                                        <input type="text" class="form-control" name="student_id" required 
                                               value="<?php echo set_value('student_id'); ?>"
                                               placeholder="Enter your student ID">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required">Roll Number</label>
                                        <input type="text" class="form-control" name="roll_no" required
                                               value="<?php echo set_value('roll_no'); ?>"
                                               placeholder="Enter roll number">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required">First Name</label>
                                        <input type="text" class="form-control" name="first_name" required
                                               value="<?php echo set_value('first_name'); ?>"
                                               placeholder="Enter first name">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required">Last Name</label>
                                        <input type="text" class="form-control" name="last_name" required
                                               value="<?php echo set_value('last_name'); ?>"
                                               placeholder="Enter last name">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required">Email Address</label>
                                        <input type="email" class="form-control" name="email" required
                                               value="<?php echo set_value('email'); ?>"
                                               placeholder="example@college.edu">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Mobile Number</label>
                                        <input type="text" class="form-control" name="mobile"
                                               value="<?php echo set_value('mobile'); ?>"
                                               placeholder="Enter mobile number">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required">Password</label>
                                        <input type="password" class="form-control" name="password" required
                                               placeholder="Minimum 6 characters">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required">Confirm Password</label>
                                        <input type="password" class="form-control" name="confirm_password" required
                                               placeholder="Re-enter password">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" name="dob"
                                               value="<?php echo set_value('dob'); ?>">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Gender</label>
                                        <select class="form-control" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="Male" <?php echo set_select('gender', 'Male'); ?>>Male</option>
                                            <option value="Female" <?php echo set_select('gender', 'Female'); ?>>Female</option>
                                            <option value="Other" <?php echo set_select('gender', 'Other'); ?>>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Admission Date</label>
                                        <input type="date" class="form-control" name="admission_date"
                                               value="<?php echo set_value('admission_date', date('Y-m-d')); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Academic Information -->
                            <div class="form-section">
                                <h4 class="section-title"><i class="fas fa-graduation-cap"></i> Academic Information</h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required">Course</label>
                                        <select class="form-control" name="course_id" required>
                                            <option value="">Select Course</option>
                                            <?php if(isset($courses) && !empty($courses)): ?>
                                                <?php foreach($courses as $course): ?>
                                                <option value="<?php echo $course['id']; ?>" 
                                                        <?php echo set_select('course_id', $course['id']); ?>>
                                                    <?php echo $course['course_code'] . ' - ' . $course['course_name']; ?>
                                                </option>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <option value="1">BCA - Bachelor of Computer Applications</option>
                                                <option value="2">BSC - Bachelor of Science</option>
                                                <option value="3">MCA - Master of Computer Applications</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Semester</label>
                                        <select class="form-control" name="semester">
                                            <?php for($i=1; $i<=8; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo set_select('semester', $i); ?>>
                                                Semester <?php echo $i; ?>
                                            </option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Section</label>
                                        <input type="text" class="form-control" name="section" 
                                               value="<?php echo set_value('section', 'A'); ?>"
                                               placeholder="Section">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Parent Information -->
                            <div class="form-section">
                                <h4 class="section-title"><i class="fas fa-users"></i> Parent Information</h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Father's Name</label>
                                        <input type="text" class="form-control" name="father_name"
                                               value="<?php echo set_value('father_name'); ?>"
                                               placeholder="Enter father's name">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Mother's Name</label>
                                        <input type="text" class="form-control" name="mother_name"
                                               value="<?php echo set_value('mother_name'); ?>"
                                               placeholder="Enter mother's name">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Address Information -->
                            <div class="form-section">
                                <h4 class="section-title"><i class="fas fa-home"></i> Address Information</h4>
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" name="address" rows="2"
                                              placeholder="Enter your address"><?php echo set_value('address'); ?></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" name="city"
                                               value="<?php echo set_value('city'); ?>"
                                               placeholder="City">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">State</label>
                                        <input type="text" class="form-control" name="state"
                                               value="<?php echo set_value('state'); ?>"
                                               placeholder="State">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" class="form-control" name="pincode"
                                               value="<?php echo set_value('pincode'); ?>"
                                               placeholder="Pincode">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Buttons -->
                            <div class="row mt-4">
                                <div class="col-md-6 mb-2">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-user-plus"></i> Register Now
                                    </button>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <a href="<?php echo site_url('auth/login'); ?>" class="btn btn-secondary btn-lg w-100">
                                        <i class="fas fa-sign-in-alt"></i> Back to Login
                                    </a>
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <p class="mb-0">
                                    Already have an account? 
                                    <a href="<?php echo site_url('auth/login'); ?>" class="text-decoration-none fw-bold">
                                        Login here
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength indicator
        const passwordInput = document.querySelector('input[name="password"]');
        const confirmInput = document.querySelector('input[name="confirm_password"]');
        
        function checkPasswordStrength(password) {
            let strength = 0;
            
            if(password.length >= 8) strength++;
            if(/[A-Z]/.test(password)) strength++;
            if(/[0-9]/.test(password)) strength++;
            if(/[^A-Za-z0-9]/.test(password)) strength++;
            
            return strength;
        }
        
        function updatePasswordStrength() {
            const password = passwordInput.value;
            const strength = checkPasswordStrength(password);
            
            // Remove existing indicator
            let indicator = document.getElementById('password-strength');
            if(!indicator) {
                indicator = document.createElement('div');
                indicator.id = 'password-strength';
                indicator.className = 'mt-1 small';
                passwordInput.parentNode.appendChild(indicator);
            }
            
            let message = '';
            let color = '';
            
            if(password.length === 0) {
                message = '';
            } else if(strength < 2) {
                message = 'Weak password';
                color = '#dc3545';
            } else if(strength < 4) {
                message = 'Medium password';
                color = '#fd7e14';
            } else {
                message = 'Strong password';
                color = '#198754';
            }
            
            indicator.innerHTML = message;
            indicator.style.color = color;
        }
        
        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            
            // Remove existing match indicator
            let matchIndicator = document.getElementById('password-match');
            if(!matchIndicator) {
                matchIndicator = document.createElement('div');
                matchIndicator.id = 'password-match';
                matchIndicator.className = 'mt-1 small';
                confirmInput.parentNode.appendChild(matchIndicator);
            }
            
            if(confirm.length === 0) {
                matchIndicator.innerHTML = '';
            } else if(password === confirm) {
                matchIndicator.innerHTML = '✓ Passwords match';
                matchIndicator.style.color = '#198754';
            } else {
                matchIndicator.innerHTML = '✗ Passwords do not match';
                matchIndicator.style.color = '#dc3545';
            }
        }
        
        passwordInput.addEventListener('input', updatePasswordStrength);
        passwordInput.addEventListener('input', checkPasswordMatch);
        confirmInput.addEventListener('input', checkPasswordMatch);
        
        // Auto-focus on first input
        document.querySelector('input[name="student_id"]').focus();
    </script>
</body>
</html>