<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Available Job Postings</h1>
    <a href="<?= BASE_URL ?>/applicant/cv" class="btn btn-outline-primary">
        <i class="fas fa-file-upload me-1"></i>Manage CVs
    </a>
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
    <?php if (empty($jobs)): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-briefcase fa-4x text-muted mb-3"></i>
                    <h4>No Jobs Available</h4>
                    <p class="text-muted">There are currently no active job postings. Please check back later.</p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($jobs as $job): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 job-card">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($job['title']) ?></h5>
                        <p class="card-text text-muted">
                            <?= strlen($job['description']) > 120 ? 
                                substr($job['description'], 0, 120) . '...' : 
                                $job['description'] ?>
                        </p>
                        
                        <div class="mb-3">
                            <?php if ($job['min_education']): ?>
                                <small class="text-muted">
                                    <i class="fas fa-graduation-cap me-1"></i>
                                    <?= htmlspecialchars($job['min_education']) ?>
                                </small><br>
                            <?php endif; ?>
                            
                            <?php if ($job['min_experience']): ?>
                                <small class="text-muted">
                                    <i class="fas fa-briefcase me-1"></i>
                                    <?= htmlspecialchars($job['min_experience']) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Posted: <?= date('M j, Y', strtotime($job['created_at'])) ?>
                            </small>
                            
                            <?php if ($job['has_applied']): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-check me-1"></i>Applied
                                </span>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/applicant/jobs/<?= $job['id'] ?>" 
                                   class="btn btn-primary btn-sm">
                                    View & Apply
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<style>
.job-card {
    transition: transform 0.2s;
    border: 1px solid #e0e0e0;
}
.job-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>