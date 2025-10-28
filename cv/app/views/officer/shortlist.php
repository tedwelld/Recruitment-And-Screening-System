<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Shortlisted Applicants</h1>
    <?php if ($selectedJobId && !empty($shortlist)): ?>
        <div class="btn-group">
            <a href="<?= BASE_URL ?>/officer/shortlist/<?= $selectedJobId ?>/export?format=csv" 
               class="btn btn-outline-success">
                <i class="fas fa-file-csv me-1"></i>Export CSV
            </a>
            <a href="<?= BASE_URL ?>/officer/shortlist/<?= $selectedJobId ?>/export?format=pdf" 
               class="btn btn-outline-danger">
                <i class="fas fa-file-pdf me-1"></i>Export PDF
            </a>
        </div>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!-- Job Selection -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/officer/shortlist" class="row g-3">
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
        </form>
    </div>
</div>

<?php if ($selectedJobId && $selectedJob): ?>
    <!-- Shortlist Generation -->
    <?php if (empty($shortlist)): ?>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Generate Shortlist</h5>
                <p class="card-text">No shortlist has been generated for this job yet. Generate a shortlist by selecting the top candidates.</p>
                
                <form method="POST" action="<?= BASE_URL ?>/officer/shortlist/<?= $selectedJobId ?>/generate" 
                      class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="top_n" class="form-label">Number of Top Candidates to Shortlist</label>
                        <select class="form-select" id="top_n" name="top_n" required>
                            <option value="3">Top 3</option>
                            <option value="5" selected>Top 5</option>
                            <option value="10">Top 10</option>
                            <option value="15">Top 15</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-list-check me-1"></i>Generate Shortlist
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <!-- Shortlist Display -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    Shortlist for: <?= htmlspecialchars($selectedJob['title']) ?>
                    <span class="badge bg-success ms-2"><?= count($shortlist) ?> Candidates</span>
                </h5>
                <form method="POST" action="<?= BASE_URL ?>/officer/shortlist/<?= $selectedJobId ?>/generate" 
                      class="d-flex align-items-center">
                    <select class="form-select me-2" name="top_n" style="width: auto;">
                        <option value="3">Top 3</option>
                        <option value="5" selected>Top 5</option>
                        <option value="10">Top 10</option>
                        <option value="15">Top 15</option>
                    </select>
                    <button type="submit" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-sync-alt me-1"></i>Regenerate
                    </button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-success">
                            <tr>
                                <th width="80">Rank</th>
                                <th>Applicant</th>
                                <th>Contact</th>
                                <th>CV Score</th>
                                <th>Test Score</th>
                                <th>Total Score</th>
                                <th>CV File</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($shortlist as $candidate): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-<?= 
                                                $candidate['rank_position'] == 1 ? 'warning' : 
                                                ($candidate['rank_position'] <= 3 ? 'success' : 'primary')
                                            ?> me-2" style="font-size: 1.1em;">
                                                #<?= $candidate['rank_position'] ?>
                                            </span>
                                            <?php if ($candidate['rank_position'] == 1): ?>
                                                <i class="fas fa-crown text-warning" title="Top Candidate"></i>
                                            <?php elseif ($candidate['rank_position'] <= 3): ?>
                                                <i class="fas fa-medal text-success" title="Top 3"></i>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($candidate['applicant_name']) ?></strong>
                                    </td>
                                    <td>
                                        <small>
                                            <i class="fas fa-envelope text-muted me-1"></i><?= htmlspecialchars($candidate['email']) ?>
                                            <br>
                                            <i class="fas fa-phone text-muted me-1"></i><?= htmlspecialchars($candidate['phone']) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= $candidate['cv_score'] ?>/40</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= $candidate['test_score'] ?>/60</span>
                                    </td>
                                    <td>
                                        <strong class="text-success"><?= $candidate['total_score'] ?>/100</strong>
                                    </td>
                                    <td>
                                        <?php if ($candidate['cv_file']): ?>
                                            <a href="<?= BASE_URL ?>/officer/cv-review/<?= $candidate['cv_id'] ?? '' ?>" 
                                               class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-file-alt me-1"></i>View CV
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">No CV</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= BASE_URL ?>/officer/applicants/<?= $candidate['user_id'] ?>" 
                                               class="btn btn-outline-primary" title="View Profile">
                                                <i class="fas fa-user"></i>
                                            </a>
                                            <a href="mailto:<?= htmlspecialchars($candidate['email']) ?>" 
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
                
                <!-- Export Options -->
                <div class="mt-4 p-3 bg-light rounded">
                    <h6>Export Shortlist</h6>
                    <p class="text-muted mb-3">Download the shortlist in your preferred format for sharing or record-keeping.</p>
                    <div class="btn-group">
                        <a href="<?= BASE_URL ?>/officer/shortlist/<?= $selectedJobId ?>/export?format=csv" 
                           class="btn btn-success">
                            <i class="fas fa-file-csv me-1"></i>Export as CSV
                        </a>
                        <a href="<?= BASE_URL ?>/officer/shortlist/<?= $selectedJobId ?>/export?format=pdf" 
                           class="btn btn-danger">
                            <i class="fas fa-file-pdf me-1"></i>Export as PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php elseif ($selectedJobId && !$selectedJob): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        Job not found or you don't have permission to view it.
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-list-check fa-4x text-muted mb-3"></i>
            <h4>Select a Job</h4>
            <p class="text-muted">Choose a job from the dropdown above to manage shortlists.</p>
        </div>
    </div>
<?php endif; ?>