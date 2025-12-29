<div class="container-fluid">
    <h1 class="h3 mb-4">Fee Management</h1>
    
    <!-- Fee Summary -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Paid</h5>
                    <h2>₹<?php echo isset($summary['total_paid']) ? number_format($summary['total_paid'], 2) : '0.00'; ?></h2>
                    <p class="card-text">Amount paid till date</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Total Due</h5>
                    <h2>₹<?php echo isset($summary['total_due']) ? number_format($summary['total_due'], 2) : '0.00'; ?></h2>
                    <p class="card-text">Pending payment</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Next Due Date</h5>
                    <h2>
                        <?php 
                        if(isset($fees) && !empty($fees)) {
                            $next_due = null;
                            foreach($fees as $fee) {
                                if($fee['status'] == 'unpaid' && (!$next_due || strtotime($fee['due_date']) < strtotime($next_due))) {
                                    $next_due = $fee['due_date'];
                                }
                            }
                            echo $next_due ? date('d M Y', strtotime($next_due)) : 'No Dues';
                        } else {
                            echo 'No Dues';
                        }
                        ?>
                    </h2>
                    <p class="card-text">Upcoming payment</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Fee Details Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Fee Details</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">
                        <i class="fas fa-credit-card"></i> Make Payment
                    </button>
                </div>
                <div class="card-body">
                    <?php if(!empty($fees)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Fee ID</th>
                                    <th>Fee Type</th>
                                    <th>Amount</th>
                                    <th>Due Date</th>
                                    <th>Paid Amount</th>
                                    <th>Payment Date</th>
                                    <th>Status</th>
                                    <th>Receipt</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($fees as $fee): 
                                    $is_overdue = strtotime($fee['due_date']) < time() && $fee['status'] == 'unpaid';
                                ?>
                                <tr class="<?php echo $is_overdue ? 'table-danger' : ''; ?>">
                                    <td>FEE<?php echo str_pad($fee['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $fee['fee_type'] == 'Tuition' ? 'primary' : 
                                                  ($fee['fee_type'] == 'Library' ? 'info' : 
                                                  ($fee['fee_type'] == 'Hostel' ? 'warning' : 
                                                  ($fee['fee_type'] == 'Exam' ? 'success' : 'secondary')));
                                        ?>">
                                            <?php echo $fee['fee_type']; ?>
                                        </span>
                                    </td>
                                    <td>₹<?php echo number_format($fee['amount'], 2); ?></td>
                                    <td>
                                        <?php echo date('d M Y', strtotime($fee['due_date'])); ?>
                                        <?php if($is_overdue): ?>
                                        <br><small class="text-danger">
                                            <i class="fas fa-exclamation-triangle"></i> Overdue
                                        </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>₹<?php echo number_format($fee['paid_amount'], 2); ?></td>
                                    <td>
                                        <?php echo $fee['payment_date'] ? date('d M Y', strtotime($fee['payment_date'])) : '--'; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $fee['status'] == 'paid' ? 'success' : 
                                                  ($fee['status'] == 'partial' ? 'warning' : 'danger');
                                        ?>">
                                            <?php echo ucfirst($fee['status']); ?>
                                        </span>
                                        <?php if($fee['status'] == 'partial'): ?>
                                        <br><small class="text-warning">
                                            Balance: ₹<?php echo number_format($fee['amount'] - $fee['paid_amount'], 2); ?>
                                        </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($fee['paid_amount'] > 0): ?>
                                        <button class="btn btn-sm btn-outline-primary view-receipt" 
                                                data-fee-id="<?php echo $fee['id']; ?>">
                                            <i class="fas fa-receipt"></i> View
                                        </button>
                                        <?php else: ?>
                                        <span class="text-muted">--</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($fee['status'] != 'paid'): ?>
                                        <button class="btn btn-sm btn-success pay-fee" 
                                                data-fee-id="<?php echo $fee['id']; ?>"
                                                data-amount="<?php echo $fee['amount'] - $fee['paid_amount']; ?>">
                                            <i class="fas fa-credit-card"></i> Pay
                                        </button>
                                        <?php else: ?>
                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i> Paid
                                        </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Fee Summary -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Summary</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Total Fees:</td>
                                            <td class="text-end">
                                                ₹<?php 
                                                $total = 0;
                                                foreach($fees as $fee) $total += $fee['amount'];
                                                echo number_format($total, 2);
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Total Paid:</td>
                                            <td class="text-end text-success">
                                                ₹<?php 
                                                $paid = 0;
                                                foreach($fees as $fee) $paid += $fee['paid_amount'];
                                                echo number_format($paid, 2);
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Balance Due:</td>
                                            <td class="text-end text-danger">
                                                ₹<?php echo number_format($total - $paid, 2); ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Payment Instructions</h6>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success"></i> Payments can be made online or offline</li>
                                        <li><i class="fas fa-check text-success"></i> Keep the payment receipt for future reference</li>
                                        <li><i class="fas fa-check text-success"></i> Late payments may incur penalty charges</li>
                                        <li><i class="fas fa-check text-success"></i> Contact accounts department for any queries</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-money-check-alt fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No Fee Records</h4>
                        <p class="text-muted">No fee records found for your account.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Make Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="paymentForm">
                    <div class="mb-3">
                        <label class="form-label">Select Fee</label>
                        <select class="form-control" id="selectedFee" required>
                            <option value="">Select Fee to Pay</option>
                            <?php foreach($fees as $fee): 
                                if($fee['status'] != 'paid'): ?>
                            <option value="<?php echo $fee['id']; ?>" 
                                    data-amount="<?php echo $fee['amount'] - $fee['paid_amount']; ?>">
                                <?php echo $fee['fee_type']; ?> - 
                                ₹<?php echo number_format($fee['amount'] - $fee['paid_amount'], 2); ?> 
                                (Due: <?php echo date('d M Y', strtotime($fee['due_date'])); ?>)
                            </option>
                            <?php endif; endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Amount to Pay (₹)</label>
                        <input type="number" class="form-control" id="paymentAmount" 
                               min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Payment Mode</label>
                        <select class="form-control" id="paymentMode" required>
                            <option value="">Select Mode</option>
                            <option value="Online">Online Payment</option>
                            <option value="Cash">Cash</option>
                            <option value="Card">Card</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Transaction ID (if online)</label>
                        <input type="text" class="form-control" id="transactionId" 
                               placeholder="Enter transaction ID">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmPayment">Proceed to Pay</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Update payment amount when fee is selected
    $('#selectedFee').change(function() {
        var selectedOption = $(this).find('option:selected');
        var dueAmount = selectedOption.data('amount');
        $('#paymentAmount').val(dueAmount);
        $('#paymentAmount').attr('max', dueAmount);
    });
    
    // Individual pay buttons
    $('.pay-fee').click(function() {
        var feeId = $(this).data('fee-id');
        var amount = $(this).data('amount');
        
        $('#selectedFee').val(feeId);
        $('#paymentAmount').val(amount);
        $('#paymentAmount').attr('max', amount);
        
        $('#paymentModal').modal('show');
    });
    
    // Confirm payment
    $('#confirmPayment').click(function() {
        var feeId = $('#selectedFee').val();
        var amount = $('#paymentAmount').val();
        var mode = $('#paymentMode').val();
        var transId = $('#transactionId').val();
        
        if(!feeId || !amount || !mode) {
            alert('Please fill all required fields');
            return;
        }
        
        if(confirm('Confirm payment of ₹' + amount + '?')) {
            // AJAX call to process payment
            $.ajax({
                url: '<?php echo site_url("student/dashboard/process_payment"); ?>',
                method: 'POST',
                data: {
                    fee_id: feeId,
                    amount: amount,
                    mode: mode,
                    transaction_id: transId
                },
                success: function(response) {
                    alert('Payment successful! Receipt will be generated.');
                    location.reload();
                },
                error: function() {
                    alert('Payment failed. Please try again.');
                }
            });
        }
    });
    
    // View receipt
    $('.view-receipt').click(function() {
        var feeId = $(this).data('fee-id');
        window.open('<?php echo site_url("student/dashboard/receipt/"); ?>' + feeId, '_blank');
    });
});
</script>