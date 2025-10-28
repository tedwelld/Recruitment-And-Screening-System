<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Applicant Dashboard</h1>
</div>

<!-- Welcome Message -->
<div class="alert alert-info mb-4">
    <h4 class="alert-heading">Welcome, <?= htmlspecialchars($_SESSION['user']['first_name']) ?>!</h4>
    <p class="mb-0">Track your job applications and manage your CVs from this dashboard.</p>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Applications</h5>
                        <h2 class="mb-0"><?= $stats['total_applications'] ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-paper-plane fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">CV Status</h5>
                        <h6 class="mb-0 text-capitalize">
                            <?= $stats['cv_uploaded'] ? $stats['latest_cv_status'] : 'Not Uploaded' ?>
                        </h6>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Pending Reviews</h5>
                        <h2 class="mb-0"><?= $stats['pending_applications'] ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Quick Actions</h5>
                        <div class="btn-group-vertical">
                            <a href="<?= BASE_URL ?>/applicant/jobs" class="btn btn-sm btn-light mb-1">Browse Jobs</a>
                            <a href="<?= BASE_URL ?>/applicant/cv" class="btn btn-sm btn-light">Upload CV</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Applications -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Applications</h5>
                <a href="<?= BASE_URL ?>/applicant/jobs" class="btn btn-primary btn-sm">
                    <i class="fas fa-briefcase me-1"></i>View All Jobs
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($recentApplications)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-paper-plane fa-3x text-muted mb-3"></i>
                        <p class="text-muted">You haven't applied to any jobs yet.</p>
                        <a href="<?= BASE_URL ?>/applicant/jobs" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Browse Available Jobs
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Applied Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentApplications as $application): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($application['job_title']) ?></td>
                                        <td><?= date('M j, Y', strtotime($application['applied_at'])) ?></td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $application['status'] === 'applied' ? 'primary' : 
                                                ($application['status'] === 'shortlisted' ? 'success' : 
                                                ($application['status'] === 'rejected' ? 'danger' : 'warning'))
                                            ?> text-capitalize">
                                                <?= $application['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?= BASE_URL ?>/applicant/jobs/<?= $application['job_id'] ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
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
                <h5 class="mb-0">Quick Tips</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6><i class="fas fa-file-alt text-primary me-2"></i>CV Requirements</h6>
                    <small class="text-muted">Ensure your CV includes: Education, Work Experience, Skills, and Certifications sections.</small>
                </div>
                <div class="mb-3">
                    <h6><i class="fas fa-check-circle text-success me-2"></i>Application Status</h6>
                    <small class="text-muted">Check back regularly for updates on your applications.</small>
                </div>
                <div>
                    <h6><i class="fas fa-bell text-warning me-2"></i>Notifications</h6>
                    <small class="text-muted">You'll be notified when you're shortlisted for a position.</small>
                </div>
            </div>
        </div>
    </div>
</div>