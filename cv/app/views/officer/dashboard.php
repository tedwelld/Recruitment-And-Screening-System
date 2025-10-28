<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Officer Dashboard</h1>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Applicants</h5>
                        <h2 class="mb-0"><?= $stats['total_applicants'] ?? 0 ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x opacity-50"></i>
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
                        <h5 class="card-title">Job Postings</h5>
                        <h2 class="mb-0"><?= $stats['total_jobs'] ?? 0 ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-briefcase fa-2x opacity-50"></i>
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
                        <h5 class="card-title">Pending CVs</h5>
                        <h2 class="mb-0"><?= $stats['pending_cvs'] ?? 0 ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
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
                        <h5 class="card-title">My Jobs</h5>
                        <h2 class="mb-0"><?= count($recentJobs) ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clipboard-list fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Jobs -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">My Recent Job Postings</h5>
                <a href="<?= BASE_URL ?>/officer/jobs/create" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>New Job
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($recentJobs)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-briefcase fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No job postings yet. Create your first job posting!</p>
                        <a href="<?= BASE_URL ?>/officer/jobs/create" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Create Job
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Requirements</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentJobs as $job): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($job['title']) ?></td>
                                        <td>
                                            <small class="text-muted">
                                                <?= strlen($job['requirements']) > 100 ? 
                                                    substr($job['requirements'], 0, 100) . '...' : 
                                                    $job['requirements'] ?>
                                            </small>
                                        </td>
                                        <td><?= date('M j, Y', strtotime($job['created_at'])) ?></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>/officer/jobs/<?= $job['id'] ?>/edit" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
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
</div>