<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Job Management</h1>
    <a href="<?= BASE_URL ?>/officer/jobs/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Create New Job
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

<div class="card">
    <div class="card-body">
        <?php if (empty($jobs)): ?>
            <div class="text-center py-5">
                <i class="fas fa-briefcase fa-4x text-muted mb-3"></i>
                <h4>No Job Postings Yet</h4>
                <p class="text-muted mb-4">Create your first job posting to start receiving applications.</p>
                <a href="<?= BASE_URL ?>/officer/jobs/create" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Create Your First Job
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Job Title</th>
                            <th>Description</th>
                            <th>Requirements</th>
                            <th>Min Education</th>
                            <th>Min Experience</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jobs as $job): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($job['title']) ?></strong>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= strlen($job['description']) > 50 ? 
                                            substr($job['description'], 0, 50) . '...' : 
                                            $job['description'] ?>
                                    </small>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= strlen($job['requirements']) > 50 ? 
                                            substr($job['requirements'], 0, 50) . '...' : 
                                            $job['requirements'] ?>
                                    </small>
                                </td>
                                <td><?= htmlspecialchars($job['min_education'] ?? 'Not specified') ?></td>
                                <td><?= htmlspecialchars($job['min_experience'] ?? 'Not specified') ?></td>
                                <td><?= date('M j, Y', strtotime($job['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= BASE_URL ?>/officer/jobs/<?= $job['id'] ?>/edit" 
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="confirmDelete(<?= $job['id'] ?>)" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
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

<script>
function confirmDelete(jobId) {
    if (confirm('Are you sure you want to delete this job posting? This action cannot be undone.')) {
        // You'll need to implement the delete functionality
        alert('Delete functionality to be implemented for job ID: ' + jobId);
    }
}
</script>