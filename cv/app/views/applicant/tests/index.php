<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Tests</h1>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Available Tests -->
<?php if (!empty($availableTests)): ?>
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-clipboard-list me-2"></i>Available Tests
                <span class="badge bg-light text-primary ms-2"><?= count($availableTests) ?></span>
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <?php foreach ($availableTests as $testData): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-primary">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($testData['test']['title']) ?></h5>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-briefcase me-1"></i>
                                        <?= htmlspecialchars($testData['job_title']) ?>
                                    </small>
                                </p>
                                <p class="card-text"><?= htmlspecialchars($testData['test']['description']) ?></p>
                                
                                <div class="mb-2">
                                    <span class="badge bg-info me-2">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= $testData['test']['time_limit'] ? $testData['test']['time_limit'] . ' mins' : 'No time limit' ?>
                                    </span>
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-question-circle me-1"></i>
                                        <?= $testData['test']['question_count'] ?> questions
                                    </span>
                                </div>
                                
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-flag me-1"></i>
                                        Passing Score: <?= $testData['test']['passing_score'] ?>%
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <?php if ($testData['attempt']): ?>
                                    <a href="<?= BASE_URL ?>/applicant/tests/<?= $testData['test']['id'] ?>" 
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-play-circle me-1"></i>Continue Test
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/applicant/tests/<?= $testData['test']['id'] ?>" 
                                       class="btn btn-success btn-sm">
                                        <i class="fas fa-play me-1"></i>Start Test
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Completed Tests -->
<?php if (!empty($completedTests)): ?>
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="fas fa-check-circle me-2"></i>Completed Tests
                <span class="badge bg-light text-success ms-2"><?= count($completedTests) ?></span>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Test Name</th>
                            <th>Job Position</th>
                            <th>Score</th>
                            <th>Status</th>
                            <th>Completed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($completedTests as $testData): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($testData['test']['title']) ?></strong>
                                    <br>
                                    <small class="text-muted"><?= htmlspecialchars($testData['test']['description']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($testData['job_title']) ?></td>
                                <td>
                                    <?php 
                                    $score = $testData['attempt']['score'];
                                    $maxScore = 100; // Assuming max score is 100 for simplicity
                                    $percentage = ($score / $maxScore) * 100;
                                    $passed = $percentage >= $testData['test']['passing_score'];
                                    ?>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-<?= $passed ? 'success' : 'danger' ?> me-2">
                                            <?= $score ?>/<?= $maxScore ?>
                                        </span>
                                        <small class="text-muted">(<?= round($percentage) ?>%)</small>
                                    </div>
                                    <div class="progress mt-1" style="height: 5px; width: 100px;">
                                        <div class="progress-bar bg-<?= $passed ? 'success' : 'danger' ?>" 
                                             style="width: <?= $percentage ?>%"></div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $passed ? 'success' : 'danger' ?>">
                                        <?= $passed ? 'Passed' : 'Failed' ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= date('M j, Y g:i A', strtotime($testData['attempt']['completed_at'])) ?>
                                    </small>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/applicant/tests/<?= $testData['test']['id'] ?>/results" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-chart-bar me-1"></i>View Results
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (empty($availableTests) && empty($completedTests)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
            <h4>No Tests Available</h4>
            <p class="text-muted mb-3">You don't have any tests assigned yet. Tests will appear here after you apply for jobs.</p>
            <a href="<?= BASE_URL ?>/applicant/jobs" class="btn btn-primary">
                <i class="fas fa-briefcase me-1"></i>Browse Jobs
            </a>
        </div>
    </div>
<?php endif; ?>