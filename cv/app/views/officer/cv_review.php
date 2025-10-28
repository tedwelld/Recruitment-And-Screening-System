<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">CV Review</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= BASE_URL ?>/officer/cv-review" class="btn btn-outline-secondary <?= !$currentStatus ? 'active' : '' ?>">All</a>
            <a href="<?= BASE_URL ?>/officer/cv-review?status=valid" class="btn btn-outline-success <?= $currentStatus === 'valid' ? 'active' : '' ?>">Valid</a>
            <a href="<?= BASE_URL ?>/officer/cv-review?status=invalid" class="btn btn-outline-danger <?= $currentStatus === 'invalid' ? 'active' : '' ?>">Invalid</a>
            <a href="<?= BASE_URL ?>/officer/cv-review?status=pending" class="btn btn-outline-warning <?= $currentStatus === 'pending' ? 'active' : '' ?>">Pending</a>
        </div>
    </div>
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
        <?php if (empty($cvs)): ?>
            <div class="text-center py-5">
                <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                <h4>No CVs to Review</h4>
                <p class="text-muted">There are currently no CVs matching your selected filter.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Applicant</th>
                            <th>Job Applied</th>
                            <th>CV File</th>
                            <th>Status</th>
                            <th>Upload Date</th>
                            <th>Score</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cvs as $cv): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($cv['applicant_name']) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($cv['email']) ?></small>
                                </td>
                                <td>
                                    <?= $cv['job_title'] ? htmlspecialchars($cv['job_title']) : '<span class="text-muted">Not specified</span>' ?>
                                </td>
                                <td>
                                    <i class="fas fa-file-<?= pathinfo($cv['file_name'], PATHINFO_EXTENSION) === 'pdf' ? 'pdf text-danger' : 'word text-primary' ?> me-1"></i>
                                    <?= htmlspecialchars($cv['file_name']) ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $cv['status'] === 'valid' ? 'success' : 
                                        ($cv['status'] === 'invalid' ? 'danger' : 'warning')
                                    ?> text-capitalize">
                                        <?= $cv['status'] ?>
                                    </span>
                                </td>
                                <td><?= date('M j, Y g:i A', strtotime($cv['uploaded_at'])) ?></td>
                                <td>
    <?php if (isset($cv['score']) && $cv['score'] !== null && $cv['score'] > 0): ?>
        <span class="badge bg-info"><?= $cv['score'] ?>/40</span>
    <?php else: ?>
        <span class="text-muted">Not scored</span>
    <?php endif; ?>
</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= BASE_URL ?>/officer/cv-review/<?= $cv['id'] ?>" 
                                           class="btn btn-outline-primary" title="Review CV">
                                            <i class="fas fa-eye"></i> Review
                                        </a>
                                        <a href="<?= BASE_URL . '/' . $cv['file_path'] ?>" 
                                           target="_blank" class="btn btn-outline-secondary" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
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