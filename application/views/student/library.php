<div class="container-fluid">
    <h1 class="h3 mb-4">Library</h1>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Issued Books</h5>
                    <h2><?php echo isset($issued_books) ? count($issued_books) : 0; ?></h2>
                    <p class="card-text">Currently with you</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Overdue</h5>
                    <h2>
                        <?php 
                        $overdue = 0;
                        if(isset($issued_books)) {
                            foreach($issued_books as $book) {
                                if(strtotime($book['due_date']) < time() && $book['status'] == 'issued') {
                                    $overdue++;
                                }
                            }
                        }
                        echo $overdue;
                        ?>
                    </h2>
                    <p class="card-text">Books to return</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Fine Due</h5>
                    <h2>
                        <?php 
                        $total_fine = 0;
                        if(isset($issued_books)) {
                            foreach($issued_books as $book) {
                                $total_fine += $book['fine_amount'] ?: 0;
                            }
                        }
                        echo '₹' . number_format($total_fine, 2);
                        ?>
                    </h2>
                    <p class="card-text">Pending payment</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Available</h5>
                    <h2><?php echo isset($available_books) ? count($available_books) : 0; ?></h2>
                    <p class="card-text">Books in library</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabs -->
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-tabs" id="libraryTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="issued-tab" data-bs-toggle="tab" data-bs-target="#issued" type="button">
                        <i class="fas fa-book"></i> Issued Books
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="available-tab" data-bs-toggle="tab" data-bs-target="#available" type="button">
                        <i class="fas fa-search"></i> Available Books
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button">
                        <i class="fas fa-history"></i> History
                    </button>
                </li>
            </ul>
            
            <div class="tab-content" id="libraryTabsContent">
                <!-- Issued Books Tab -->
                <div class="tab-pane fade show active" id="issued" role="tabpanel">
                    <div class="card mt-3">
                        <div class="card-body">
                            <?php if(!empty($issued_books)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Book ID</th>
                                            <th>Title</th>
                                            <th>Author</th>
                                            <th>Issue Date</th>
                                            <th>Due Date</th>
                                            <th>Status</th>
                                            <th>Fine</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($issued_books as $book): 
                                            $is_overdue = strtotime($book['due_date']) < time() && $book['status'] == 'issued';
                                        ?>
                                        <tr class="<?php echo $is_overdue ? 'table-danger' : ''; ?>">
                                            <td><?php echo $book['book_id']; ?></td>
                                            <td>
                                                <strong><?php echo $book['title']; ?></strong><br>
                                                <small class="text-muted">ISBN: <?php echo $book['isbn']; ?></small>
                                            </td>
                                            <td><?php echo $book['author']; ?></td>
                                            <td><?php echo date('d M Y', strtotime($book['issue_date'])); ?></td>
                                            <td>
                                                <?php echo date('d M Y', strtotime($book['due_date'])); ?>
                                                <?php if($is_overdue): ?>
                                                <br><small class="text-danger">
                                                    <i class="fas fa-exclamation-triangle"></i> Overdue
                                                </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $book['status'] == 'issued' ? 'primary' : 
                                                          ($book['status'] == 'overdue' ? 'danger' : 'success');
                                                ?>">
                                                    <?php echo ucfirst($book['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($book['fine_amount'] > 0): ?>
                                                <span class="text-danger">₹<?php echo number_format($book['fine_amount'], 2); ?></span>
                                                <?php else: ?>
                                                <span class="text-success">₹0.00</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($book['status'] == 'issued'): ?>
                                                <button class="btn btn-sm btn-success return-book" 
                                                        data-book-id="<?php echo $book['id']; ?>">
                                                    <i class="fas fa-undo"></i> Return
                                                </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">No Books Issued</h4>
                                <p class="text-muted">You haven't issued any books from the library.</p>
                                <a href="#available" class="btn btn-primary" data-bs-toggle="tab">
                                    <i class="fas fa-search"></i> Browse Available Books
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Available Books Tab -->
                <div class="tab-pane fade" id="available" role="tabpanel">
                    <div class="card mt-3">
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="searchBooks" placeholder="Search books by title, author, or ISBN...">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" id="filterCategory">
                                        <option value="">All Categories</option>
                                        <option value="Programming">Programming</option>
                                        <option value="Science">Science</option>
                                        <option value="Mathematics">Mathematics</option>
                                        <option value="Literature">Literature</option>
                                        <option value="History">History</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-primary w-100" id="searchBtn">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                </div>
                            </div>
                            
                            <?php if(!empty($available_books)): ?>
                            <div class="row">
                                <?php foreach($available_books as $book): ?>
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo $book['title']; ?></h5>
                                            <h6 class="card-subtitle mb-2 text-muted">By <?php echo $book['author']; ?></h6>
                                            <p class="card-text small">
                                                <strong>ISBN:</strong> <?php echo $book['isbn']; ?><br>
                                                <strong>Edition:</strong> <?php echo $book['edition']; ?><br>
                                                <strong>Publisher:</strong> <?php echo $book['publisher']; ?><br>
                                                <strong>Category:</strong> <?php echo $book['category']; ?><br>
                                                <strong>Rack No:</strong> <?php echo $book['rack_no']; ?>
                                            </p>
                                            <p class="card-text">
                                                <?php echo substr($book['description'], 0, 100); ?>...
                                            </p>
                                        </div>
                                        <div class="card-footer">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check"></i> Available (<?php echo $book['available']; ?>)
                                                </span>
                                                <button class="btn btn-sm btn-primary issue-book" 
                                                        data-book-id="<?php echo $book['id']; ?>">
                                                    <i class="fas fa-bookmark"></i> Issue
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-book fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">No Books Available</h4>
                                <p class="text-muted">All books are currently issued.</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- History Tab -->
                <div class="tab-pane fade" id="history" role="tabpanel">
                    <div class="card mt-3">
                        <div class="card-body">
                            <div class="text-center py-5">
                                <i class="fas fa-history fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">Library History</h4>
                                <p class="text-muted">Your library history will appear here.</p>
                                <p class="text-muted small">(History feature coming soon)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Library -->
<script>
$(document).ready(function() {
    // Book search functionality
    $('#searchBtn').click(function() {
        var searchTerm = $('#searchBooks').val().toLowerCase();
        var category = $('#filterCategory').val();
        
        $('.col-md-4.mb-3').each(function() {
            var bookText = $(this).text().toLowerCase();
            var bookCategory = $(this).find('.card-text small').text().toLowerCase();
            
            var showBook = true;
            
            if(searchTerm && bookText.indexOf(searchTerm) === -1) {
                showBook = false;
            }
            
            if(category && bookCategory.indexOf(category.toLowerCase()) === -1) {
                showBook = false;
            }
            
            if(showBook) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
    
    // Issue book button
    $('.issue-book').click(function() {
        var bookId = $(this).data('book-id');
        if(confirm('Are you sure you want to issue this book?')) {
            // AJAX call to issue book
            $.ajax({
                url: '<?php echo site_url("student/dashboard/issue_book"); ?>',
                method: 'POST',
                data: {book_id: bookId},
                success: function(response) {
                    alert('Book issued successfully!');
                    location.reload();
                },
                error: function() {
                    alert('Error issuing book. Please try again.');
                }
            });
        }
    });
    
    // Return book button
    $('.return-book').click(function() {
        var issueId = $(this).data('book-id');
        if(confirm('Are you sure you want to return this book?')) {
            // AJAX call to return book
            $.ajax({
                url: '<?php echo site_url("student/dashboard/return_book"); ?>',
                method: 'POST',
                data: {issue_id: issueId},
                success: function(response) {
                    alert('Book returned successfully!');
                    location.reload();
                },
                error: function() {
                    alert('Error returning book. Please try again.');
                }
            });
        }
    });
});
</script>