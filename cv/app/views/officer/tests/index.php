<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Test Management</h1>
    <a href="<?= BASE_URL ?>/officer/tests/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Create New Test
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
        <?php if (empty($tests)): ?>
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                <h4>No Tests Created</h4>
                <p class="text-muted">You haven't created any tests yet. Get started by creating your first test.</p>
                <a href="<?= BASE_URL ?>/officer/tests/create" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Create Test
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Test Title</th>
                            <th>Job</th>
                            <th>Type</th>
                            <th>Questions</th>
                            <th>Attempts</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tests as $test): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($test['title']) ?></strong>
                                    <?php if ($test['description']): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars(substr($test['description'], 0, 50)) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($test['job_title'] ?? 'N/A') ?></td>
                                <td>
                                    <span class="badge bg-<?= $test['type'] === 'aptitude' ? 'primary' : 'info' ?> text-capitalize">
                                        <?= $test['type'] ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= $test['question_count'] ?> questions</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark"><?= $test['attempt_count'] ?? 0 ?> attempts</span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $test['is_active'] ? 'success' : 'danger' ?>">
                                        <?= $test['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td><?= date('M j, Y', strtotime($test['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= BASE_URL ?>/officer/tests/<?= $test['id'] ?>" 
                                           class="btn btn-outline-primary" title="View Test">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/officer/tests/<?= $test['id'] ?>/edit" 
                                           class="btn btn-outline-info" title="Edit Test">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/officer/tests/<?= $test['id'] ?>/delete" 
                                           class="btn btn-outline-danger" title="Delete Test"
                                           onclick="return confirm('Are you sure you want to delete this test? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i>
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