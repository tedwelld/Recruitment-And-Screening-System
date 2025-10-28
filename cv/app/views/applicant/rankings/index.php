<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Rankings</h1>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (empty($rankings)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-chart-line fa-4x text-muted mb-3"></i>
            <h4>No Rankings Available</h4>
            <p class="text-muted mb-3">You haven't been ranked for any jobs yet, or rankings haven't been calculated.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="<?= BASE_URL ?>/applicant/jobs" class="btn btn-primary">
                    <i class="fas fa-briefcase me-1"></i>Browse Jobs
                </a>
                <a href="<?= BASE_URL ?>/applicant/cv" class="btn btn-outline-primary">
                    <i class="fas fa-file-alt me-1"></i>Upload CV
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- Performance Summary -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center py-3">
                    <h6 class="card-title mb-1">Total Applications</h6>
                    <h3 class="mb-0"><?= count($rankings) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center py-3">
                    <h6 class="card-title mb-1">Shortlisted</h6>
                    <h3 class="mb-0"><?= count(array_filter($rankings, fn($r) => $r['shortlisted'])) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center py-3">
                    <h6 class="card-title mb-1">Best Rank</h6>
                    <h3 class="mb-0">#<?= min(array_column($rankings, 'rank_position')) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center py-3">
                    <h6 class="card-title mb-1">Avg. Score</h6>
                    <h3 class="mb-0"><?= round(array_sum(array_column($rankings, 'total_score')) / count($rankings)) ?>%</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Rankings Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Job Application Rankings</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Job Position</th>
                            <th>Rank</th>
                            <th>Total Applicants</th>
                            <th>CV Score</th>
                            <th>Test Score</th>
                            <th>Total Score</th>
                            <th>Status</th>
                            <th>Applied Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rankings as $ranking): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($ranking['job_title']) ?></strong>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-<?= 
                                            $ranking['rank_position'] == 1 ? 'warning' : 
                                            ($ranking['rank_position'] <= 3 ? 'success' : 
                                            ($ranking['rank_position'] <= 10 ? 'primary' : 'secondary'))
                                        ?> me-2" style="font-size: 1.1em;">
                                            #<?= $ranking['rank_position'] ?>
                                        </span>
                                        <?php if ($ranking['rank_position'] == 1): ?>
                                            <i class="fas fa-crown text-warning" title="Top Rank!"></i>
                                        <?php elseif ($ranking['rank_position'] <= 3): ?>
                                            <i class="fas fa-medal text-success" title="Top 3"></i>
                                        <?php elseif ($ranking['rank_position'] <= 10): ?>
                                            <i class="fas fa-star text-primary" title="Top 10"></i>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted"><?= $ranking['total_applicants'] ?> applicants</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-info me-2"><?= $ranking['cv_score'] ?>/40</span>
                                        <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                            <div class="progress-bar bg-info" style="width: <?= ($ranking['cv_score'] / 40) * 100 ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary me-2"><?= $ranking['test_score'] ?>/60</span>
                                        <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                            <div class="progress-bar bg-primary" style="width: <?= ($ranking['test_score'] / 60) * 100 ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong class="text-<?= 
                                        $ranking['total_score'] >= 80 ? 'success' : 
                                        ($ranking['total_score'] >= 60 ? 'warning' : 'danger')
                                    ?>">
                                        <?= $ranking['total_score'] ?>%
                                    </strong>
                                    <div class="progress mt-1" style="height: 6px; width: 80px;">
                                        <div class="progress-bar bg-<?= 
                                            $ranking['total_score'] >= 80 ? 'success' : 
                                            ($ranking['total_score'] >= 60 ? 'warning' : 'danger')
                                        ?>" style="width: <?= $ranking['total_score'] ?>%"></div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($ranking['shortlisted']): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Shortlisted
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-<?= 
                                            $ranking['rank_position'] <= $ranking['total_applicants'] * 0.3 ? 'warning' : 'secondary'
                                        ?>">
                                            <i class="fas fa-clock me-1"></i>
                                            <?= $ranking['rank_position'] <= $ranking['total_applicants'] * 0.3 ? 'Under Review' : 'In Pool' ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= date('M j, Y', strtotime($ranking['applied_at'])) ?>
                                    </small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Performance Tips -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-lightbulb me-2 text-warning"></i>Tips to Improve Your Rankings
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex mb-3">
                        <i class="fas fa-file-alt text-primary me-3 fa-lg mt-1"></i>
                        <div>
                            <h6 class="mb-1">Improve Your CV</h6>
                            <p class="text-muted mb-0">Ensure your CV is up-to-date with relevant skills and experiences.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="fas fa-clipboard-check text-success me-3 fa-lg mt-1"></i>
                        <div>
                            <h6 class="mb-1">Complete All Tests</h6>
                            <p class="text-muted mb-0">Take all assigned aptitude and skills tests to maximize your scores.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex mb-3">
                        <i class="fas fa-briefcase text-info me-3 fa-lg mt-1"></i>
                        <div>
                            <h6 class="mb-1">Target Relevant Jobs</h6>
                            <p class="text-muted mb-0">Apply for positions that match your skills and experience.</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <i class="fas fa-sync-alt text-warning me-3 fa-lg mt-1"></i>
                        <div>
                            <h6 class="mb-1">Keep Applying</h6>
                            <p class="text-muted mb-0">Continue applying to increase your chances of getting shortlisted.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>