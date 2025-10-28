<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?= htmlspecialchars($job['title']) ?></h1>
    <a href="<?= BASE_URL ?>/applicant/jobs" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Jobs
    </a>
</div>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Job Description</h5>
                <p class="card-text"><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                
                <h6 class="mt-4">Requirements</h6>
                <p class="card-text"><?= nl2br(htmlspecialchars($job['requirements'])) ?></p>
                
                <?php if ($job['min_education'] || $job['min_experience'] || $job['required_skills']): ?>
                    <h6 class="mt-4">Qualifications</h6>
                    <ul class="list-unstyled">
                        <?php if ($job['min_education']): ?>
                            <li><i class="fas fa-graduation-cap text-primary me-2"></i> 
                                <strong>Education:</strong> <?= htmlspecialchars($job['min_education']) ?>
                            </li>
                        <?php endif; ?>
                        <?php if ($job['min_experience']): ?>
                            <li><i class="fas fa-briefcase text-primary me-2"></i> 
                                <strong>Experience:</strong> <?= htmlspecialchars($job['min_experience']) ?>
                            </li>
                        <?php endif; ?>
                        <?php if ($job['required_skills']): ?>
                            <li><i class="fas fa-tools text-primary me-2"></i> 
                                <strong>Skills:</strong> <?= htmlspecialchars($job['required_skills']) ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Apply for this Position</h5>
            </div>
            <div class="card-body">
                <?php if ($job['has_applied']): ?>
                    <div class="alert alert-success text-center">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <h6>Application Submitted</h6>
                        <p class="mb-0">You have already applied for this position.</p>
                    </div>
                <?php else: ?>
                    <?php if (empty($userCVs)): ?>
                        <div class="alert alert-warning">
                            <h6>No CV Available</h6>
                            <p>You need to upload a CV before applying for jobs.</p>
                            <a href="<?= BASE_URL ?>/applicant/cv" class="btn btn-warning btn-sm">
                                <i class="fas fa-upload me-1"></i>Upload CV
                            </a>
                        </div>
                    <?php else: ?>
                        <form method="POST" action="<?= BASE_URL ?>/applicant/jobs/<?= $job['id'] ?>/apply">
                            <div class="mb-3">
                                <label for="cv_id" class="form-label">Select CV to Submit</label>
                                <select class="form-select" id="cv_id" name="cv_id" required>
                                    <option value="">Choose a CV...</option>
                                    <?php foreach ($userCVs as $cv): ?>
                                        <option value="<?= $cv['id'] ?>">
                                            <?= htmlspecialchars($cv['file_name']) ?> 
                                            (<?= strtoupper($cv['status']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">
                                    Only validated CVs are recommended for submission.
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-1"></i>Submit Application
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body">
                <h6>Job Details</h6>
                <ul class="list-unstyled small">
                    <li><strong>Posted:</strong> <?= date('F j, Y', strtotime($job['created_at'])) ?></li>
                    <li><strong>By:</strong> <?= htmlspecialchars($job['created_by_name'] ?? 'System') ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>