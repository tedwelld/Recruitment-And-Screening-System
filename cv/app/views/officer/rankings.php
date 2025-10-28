<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Applicant Rankings</h1>
    <?php if ($selectedJobId): ?>
        <a href="<?= BASE_URL ?>/officer/shortlist?job_id=<?= $selectedJobId ?>" class="btn btn-success">
            <i class="fas fa-list-check me-1"></i>Generate Shortlist
        </a>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!-- Job Selection -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/officer/rankings" class="row g-3">
            <div class="col-md-6">
                <label for="job_id" class="form-label">Select Job</label>
                <select class="form-select" id="job_id" name="job_id" onchange="this.form.submit()">
                    <option value="">Choose a job...</option>
                    <?php foreach ($jobs as $job): ?>
                        <option value="<?= $job['id'] ?>" <?= $selectedJobId == $job['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($job['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($selectedJobId): ?>
                <div class="col-md-6 d-flex align-items-end">
                    <a href="<?= BASE_URL ?>/officer/rankings/<?= $selectedJobId ?>/calculate" 
                       class="btn btn-primary">
                        <i class="fas fa-calculator me-1"></i>Calculate Rankings
                    </a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if ($selectedJobId && $selectedJob): ?>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                Rankings for: <?= htmlspecialchars($selectedJob['title']) ?>
                <?php if (!empty($rankings)): ?>
                    <span class="badge bg-primary ms-2"><?= count($rankings) ?> Applicants</span>
                <?php endif; ?>
            </h5>
        </div>
        <div class="card-body">
            <?php if (empty($rankings)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
                    <h4>No Rankings Available</h4>
                    <p class="text-muted mb-3">Rankings have not been calculated for this job yet.</p>
                    <a href="<?= BASE_URL ?>/officer/rankings/<?= $selectedJobId ?>/calculate" 
                       class="btn btn-primary">
                        <i class="fas fa-calculator me-1"></i>Calculate Rankings
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="80">Rank</th>
                                <th>Applicant</th>
                                <th>CV Score</th>
                                <th>Test Score</th>
                                <th>Total Score</th>
                                <th>CV File</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rankings as $ranking): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-<?= 
                                                $ranking['rank_position'] <= 3 ? 'success' : 
                                                ($ranking['rank_position'] <= 10 ? 'warning' : 'secondary')
                                            ?> me-2" style="font-size: 1.1em;">
                                                #<?= $ranking['rank_position'] ?>
                                            </span>
                                            <?php if ($ranking['rank_position'] <= 3): ?>
                                                <i class="fas fa-trophy text-warning"></i>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($ranking['applicant_name']) ?></strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($ranking['email']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= $ranking['cv_score'] ?>/40</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= $ranking['test_score'] ?>/60</span>
                                    </td>
                                    <td>
                                        <strong class="text-<?= 
                                            $ranking['total_score'] >= 80 ? 'success' : 
                                            ($ranking['total_score'] >= 60 ? 'warning' : 'danger')
                                        ?>">
                                            <?= $ranking['total_score'] ?>/100
                                        </strong>
                                    </td>
                                    <td>
                                        <?php if ($ranking['cv_file']): ?>
                                            <i class="fas fa-file-alt text-muted me-1"></i>
                                            <small><?= htmlspecialchars($ranking['cv_file']) ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">No CV</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($ranking['shortlisted']): ?>
                                            <span class="badge bg-success">Shortlisted</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Not Shortlisted</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
    <div class="btn-group btn-group-sm">
        <a href="<?= BASE_URL ?>/officer/applicants/<?= $ranking['user_id'] ?>" 
           class="btn btn-outline-primary" title="View Applicant">
            <i class="fas fa-eye"></i>
        </a>
        <a href="<?= BASE_URL ?>/officer/cv-review/<?= $ranking['cv_id'] ?? '' ?>" 
           class="btn btn-outline-info" title="Review CV">
            <i class="fas fa-file-alt"></i>
        </a>
        <!-- Manual Shortlist Toggle -->
        <a href="<?= BASE_URL ?>/officer/shortlist/toggle?job_id=<?= $ranking['job_id'] ?>&user_id=<?= $ranking['user_id'] ?>" 
   class="btn btn-<?= $ranking['shortlisted'] ? 'warning' : 'outline-success' ?>" 
   title="<?= $ranking['shortlisted'] ? 'Remove from Shortlist' : 'Add to Shortlist' ?>">
    <i class="fas fa-star"></i>
</a>
    </div>
</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Score Distribution -->
                <div class="mt-4 p-3 bg-light rounded">
                    <h6>Score Distribution</h6>
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body py-2">
                                    <h6 class="mb-0">Excellent (80-100)</h6>
                                    <h4 class="mb-0">
                                        <?= count(array_filter($rankings, fn($r) => $r['total_score'] >= 80)) ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-dark">
                                <div class="card-body py-2">
                                    <h6 class="mb-0">Good (60-79)</h6>
                                    <h4 class="mb-0">
                                        <?= count(array_filter($rankings, fn($r) => $r['total_score'] >= 60 && $r['total_score'] < 80)) ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body py-2">
                                    <h6 class="mb-0">Needs Improvement (<60)</h6>
                                    <h4 class="mb-0">
                                        <?= count(array_filter($rankings, fn($r) => $r['total_score'] < 60)) ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body py-2">
                                    <h6 class="mb-0">Total Applicants</h6>
                                    <h4 class="mb-0"><?= count($rankings) ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php elseif ($selectedJobId && !$selectedJob): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        Job not found or you don't have permission to view it.
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
            <h4>Select a Job</h4>
            <p class="text-muted">Choose a job from the dropdown above to view applicant rankings.</p>
        </div>
    </div>
<?php endif; ?>