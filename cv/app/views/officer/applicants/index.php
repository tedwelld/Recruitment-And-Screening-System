<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Applicants</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= BASE_URL ?>/officer/applicants" class="btn btn-outline-primary">All Applicants</a>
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

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/officer/applicants" class="row g-3">
            <div class="col-md-8">
                <input type="text" class="form-control" name="search" placeholder="Search applicants by name or email..." 
                       value="<?= htmlspecialchars($searchTerm) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Search
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?= BASE_URL ?>/officer/applicants" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-refresh me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($applicants)): ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-4x text-muted mb-3"></i>
                <h4>No Applicants Found</h4>
                <p class="text-muted">
                    <?= $searchTerm ? 'No applicants match your search criteria.' : 'There are no applicants in the system yet.' ?>
                </p>
                <?php if ($searchTerm): ?>
                    <a href="<?= BASE_URL ?>/officer/applicants" class="btn btn-primary">
                        View All Applicants
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Applicant</th>
                            <th>Contact</th>
                            <th>Applications</th>
                            <th>Shortlisted</th>
                            <th>CVs</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applicants as $applicant): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($applicant['profile_pic']): ?>
                                            <img src="<?= BASE_URL . '/' . $applicant['profile_pic'] ?>" 
                                                 class="rounded-circle me-3" width="40" height="40">
                                        <?php else: ?>
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= htmlspecialchars($applicant['name']) ?></strong>
                                            <br><small class="text-muted">ID: <?= $applicant['id'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small>
                                        <i class="fas fa-envelope text-muted me-1"></i><?= htmlspecialchars($applicant['email']) ?>
                                        <br>
                                        <i class="fas fa-phone text-muted me-1"></i><?= htmlspecialchars($applicant['phone'] ?? 'N/A') ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= $applicant['total_applications'] ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success"><?= $applicant['shortlisted_applications'] ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= $applicant['cv_count'] ?></span>
                                </td>
                                <td>
                                    <small><?= date('M j, Y', strtotime($applicant['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= BASE_URL ?>/officer/applicants/<?= $applicant['id'] ?>" 
                                           class="btn btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="mailto:<?= htmlspecialchars($applicant['email']) ?>" 
                                           class="btn btn-outline-success" title="Send Email">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Statistics -->
            <div class="mt-4 p-3 bg-light rounded">
                <h6>Applicant Statistics</h6>
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body py-2">
                                <h6 class="mb-0">Total Applicants</h6>
                                <h4 class="mb-0"><?= count($applicants) ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body py-2">
                                <h6 class="mb-0">Total Applications</h6>
                                <h4 class="mb-0"><?= array_sum(array_column($applicants, 'total_applications')) ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body py-2">
                                <h6 class="mb-0">Total CVs</h6>
                                <h4 class="mb-0"><?= array_sum(array_column($applicants, 'cv_count')) ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body py-2">
                                <h6 class="mb-0">Avg Applications/Applicant</h6>
                                <h4 class="mb-0"><?= round(array_sum(array_column($applicants, 'total_applications')) / count($applicants), 1) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>