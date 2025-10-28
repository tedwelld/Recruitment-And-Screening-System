<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Curriculum Vitae Upload</h1>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <!-- Upload CV Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Upload New CV</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/applicant/cv/upload" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="cv_file" class="form-label">Select CV File</label>
                        <input type="file" class="form-control" id="cv_file" name="cv_file" 
                               accept=".pdf,.docx" required>
                        <div class="form-text">
                            Supported formats: PDF, DOCX. Maximum file size: 5MB.
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6>CV Requirements</h6>
                        <p class="mb-1">Your CV should include the following sections:</p>
                        <ul class="mb-0">
                            <li>Personal Information</li>
                            <li>Education</li>
                            <li>Work Experience</li>
                            <li>Skills</li>
                            <li>Certifications (optional)</li>
                            <li>References (optional)</li>
                        </ul>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-1"></i>Upload CV
                    </button>
                </form>
            </div>
        </div>

        <!-- CV List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">My Uploaded CVs</h5>
            </div>
            <div class="card-body">
                <?php if (empty($cvs)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">You haven't uploaded any CVs yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>File Name</th>
                                    <th>Upload Date</th>
                                    <th>Status</th>
                                    <th>Size</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cvs as $cv): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($cv['file_name']) ?></td>
                                        <td><?= date('M j, Y g:i A', strtotime($cv['uploaded_at'])) ?></td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $cv['status'] === 'valid' ? 'success' : 
                                                ($cv['status'] === 'invalid' ? 'danger' : 'warning')
                                            ?> text-capitalize">
                                                <?= $cv['status'] ?>
                                            </span>
                                        </td>
                                        <td><?= round($cv['file_size'] / 1024, 1) ?> KB</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= BASE_URL . '/' . $cv['file_path'] ?>" 
                                                   target="_blank" class="btn btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if ($cv['validation_notes']): ?>
                                                    <button type="button" class="btn btn-outline-info" 
                                                            title="Validation Notes" 
                                                            data-bs-toggle="popover" 
                                                            data-bs-content="<?= htmlspecialchars($cv['validation_notes']) ?>">
                                                        <i class="fas fa-info-circle"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">CV Guidelines</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6><i class="fas fa-check-circle text-success me-2"></i>Required Sections</h6>
                    <small class="text-muted">
                        Ensure your CV includes: Personal Information, Education, Work Experience, and Skills.
                    </small>
                </div>
                
                <div class="mb-3">
                    <h6><i class="fas fa-file-pdf text-danger me-2"></i>File Format</h6>
                    <small class="text-muted">
                        Upload your CV in PDF or DOCX format for best results.
                    </small>
                </div>
                
                <div class="mb-3">
                    <h6><i class="fas fa-clock text-warning me-2"></i>Validation Process</h6>
                    <small class="text-muted">
                        Your CV will be automatically validated for required sections and format.
                    </small>
                </div>
                
                <div>
                    <h6><i class="fas fa-exclamation-triangle text-danger me-2"></i>Invalid CVs</h6>
                    <small class="text-muted">
                        CVs that fail validation cannot be used for job applications until corrected.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize popovers
document.addEventListener('DOMContentLoaded', function() {
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl)
    })
});
</script>