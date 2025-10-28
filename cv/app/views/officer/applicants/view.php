<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Applicant Details: <?= htmlspecialchars($applicant['name']) ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?= BASE_URL ?>/officer/applicants" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i>Back to Applicants
        </a>
        <a href="mailto:<?= htmlspecialchars($applicant['email']) ?>" class="btn btn-success">
            <i class="fas fa-envelope me-1"></i>Contact
        </a>
    </div>
</div>

<div class="row">
    <!-- Applicant Profile -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <?php if ($applicant['profile_pic']): ?>
                    <img src="<?= BASE_URL . '/' . $applicant['profile_pic'] ?>" 
                         class="rounded-circle mb-3" width="120" height="120">
                <?php else: ?>
                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 120px; height: 120px;">
                        <i class="fas fa-user text-white fa-3x"></i>
                    </div>
                <?php endif; ?>
                
                <h4><?= htmlspecialchars($applicant['name']) ?></h4>
                <p class="text-muted">Applicant ID: <?= $applicant['id'] ?></p>
                
                <div class="d-grid gap-2">
                    <a href="mailto:<?= htmlspecialchars($applicant['email']) ?>" class="btn btn-outline-primary">
                        <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($applicant['email']) ?>
                    </a>
                    <?php if ($applicant['phone']): ?>
                        <a href="tel:<?= htmlspecialchars($applicant['phone']) ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-phone me-1"></i><?= htmlspecialchars($applicant['phone']) ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Stats</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        Total Applications
                        <span class="badge bg-primary rounded-pill"><?= $applicant['total_applications'] ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        Shortlisted
                        <span class="badge bg-success rounded-pill"><?= $applicant['shortlisted_applications'] ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        CVs Uploaded
                        <span class="badge bg-info rounded-pill"><?= $applicant['cv_count'] ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        Member Since
                        <small><?= date('M j, Y', strtotime($applicant['created_at'])) ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Applications and CVs -->
    <div class="col-md-8">
        <!-- Applications -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Job Applications</h5>
            </div>
            <div class="card-body">
                <?php if (empty($applications)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-briefcase fa-3x text-muted mb-3"></i>
                        <p class="text-muted">This applicant hasn't applied to any jobs yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Applied</th>
                                    <th>CV Score</th>
                                    <th>Test Score</th>
                                    <th>Total</th>
                                    <th>Rank</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $application): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($application['job_title']) ?></strong>
                                        </td>
                                        <td>
                                            <small><?= date('M j, Y', strtotime($application['applied_at'])) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?= $application['cv_score'] ?>/40</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?= $application['test_score'] ?>/60</span>
                                        </td>
                                        <td>
                                            <strong class="text-<?= 
                                                $application['total_score'] >= 80 ? 'success' : 
                                                ($application['total_score'] >= 60 ? 'warning' : 'danger')
                                            ?>">
                                                <?= $application['total_score'] ?>/100
                                            </strong>
                                        </td>
                                        <td>
                                            <?php if ($application['rank_position']): ?>
                                                <span class="badge bg-<?= 
                                                    $application['rank_position'] <= 3 ? 'success' : 
                                                    ($application['rank_position'] <= 10 ? 'warning' : 'secondary')
                                                ?>">
                                                    #<?= $application['rank_position'] ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $application['status'] === 'shortlisted' ? 'success' : 
                                                ($application['status'] === 'rejected' ? 'danger' : 'primary')
                                            ?> text-capitalize">
                                                <?= $application['status'] ?>
                                            </span>
                                            <?php if ($application['shortlisted']): ?>
                                                <i class="fas fa-star text-warning ms-1" title="Shortlisted"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= BASE_URL ?>/officer/jobs/<?= $application['job_id'] ?>" 
                                                   class="btn btn-outline-primary" title="View Job">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= BASE_URL ?>/officer/rankings?job_id=<?= $application['job_id'] ?>" 
                                                   class="btn btn-outline-info" title="View Rankings">
                                                    <i class="fas fa-chart-bar"></i>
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

        <!-- CVs and Test Results -->
        <div class="row">
            <!-- CVs -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Uploaded CVs</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($cvs)): ?>
                            <p class="text-muted text-center">No CVs uploaded.</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($cvs as $cv): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fas fa-file-<?= pathinfo($cv['file_name'], PATHINFO_EXTENSION) === 'pdf' ? 'pdf text-danger' : 'word text-primary' ?> me-2"></i>
                                            <small><?= htmlspecialchars($cv['file_name']) ?></small>
                                        </div>
                                        <div>
                                            <span class="badge bg-<?= 
                                                $cv['status'] === 'valid' ? 'success' : 
                                                ($cv['status'] === 'invalid' ? 'danger' : 'warning')
                                            ?> me-2 text-capitalize">
                                                <?= $cv['status'] ?>
                                            </span>
                                            <a href="<?= BASE_URL ?>/officer/cv-review/<?= $cv['id'] ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Test Results -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Test Results</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($testResults)): ?>
                            <p class="text-muted text-center">No test results available.</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($testResults as $test): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1"><?= htmlspecialchars($test['test_title']) ?></h6>
                                                <small class="text-muted"><?= htmlspecialchars($test['job_title']) ?></small>
                                            </div>
                                            <span class="badge bg-<?= 
                                                $test['score'] >= 80 ? 'success' : 
                                                ($test['score'] >= 60 ? 'warning' : 'danger')
                                            ?>">
                                                <?= $test['score'] ?>/100
                                            </span>
                                        </div>
                                        <small class="text-muted">
                                            Completed: <?= date('M j, Y', strtotime($test['completed_at'])) ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>