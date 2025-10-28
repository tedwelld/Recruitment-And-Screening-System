<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?= htmlspecialchars($test['title']) ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?= BASE_URL ?>/officer/tests" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i>Back to Tests
        </a>
        <a href="<?= BASE_URL ?>/officer/tests/<?= $test['id'] ?>/edit" class="btn btn-primary">
            <i class="fas fa-edit me-1"></i>Edit Test
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <!-- Test Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Test Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Job:</strong><br>
                    <?= htmlspecialchars($test['job_title'] ?? 'Not assigned') ?>
                </div>
                <div class="mb-3">
                    <strong>Type:</strong><br>
                    <span class="badge bg-<?= $test['type'] === 'aptitude' ? 'primary' : 'info' ?> text-capitalize">
                        <?= $test['type'] ?>
                    </span>
                </div>
                <div class="mb-3">
                    <strong>Time Limit:</strong><br>
                    <?= $test['time_limit'] > 0 ? $test['time_limit'] . ' minutes' : 'No limit' ?>
                </div>
                <div class="mb-3">
                    <strong>Passing Score:</strong><br>
                    <?= $test['passing_score'] ?>%
                </div>
                <div class="mb-3">
                    <strong>Status:</strong><br>
                    <span class="badge bg-<?= $test['is_active'] ? 'success' : 'danger' ?>">
                        <?= $test['is_active'] ? 'Active' : 'Inactive' ?>
                    </span>
                </div>
                <div class="mb-3">
                    <strong>Created:</strong><br>
                    <?= date('F j, Y g:i A', strtotime($test['created_at'])) ?>
                </div>
            </div>
        </div>

        <!-- Test Statistics -->
        <?php if ($stats && $stats['total_attempts'] > 0): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Test Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Total Attempts
                            <span class="badge bg-primary rounded-pill"><?= $stats['total_attempts'] ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Average Score
                            <span class="badge bg-info rounded-pill"><?= round($stats['average_score'], 1) ?>%</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Highest Score
                            <span class="badge bg-success rounded-pill"><?= $stats['highest_score'] ?>%</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Pass Rate
                            <span class="badge bg-<?= ($stats['passed_count'] / $stats['total_attempts'] * 100) >= 50 ? 'success' : 'warning' ?> rounded-pill">
                                <?= round($stats['passed_count'] / $stats['total_attempts'] * 100, 1) ?>%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">
        <!-- Test Description -->
        <?php if ($test['description']): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Description</h5>
                    <p class="card-text"><?= nl2br(htmlspecialchars($test['description'])) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Questions -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Test Questions (<?= count($questions) ?>)</h5>
                <span class="badge bg-primary">Total Weight: <?= array_sum(array_column($questions, 'weight')) ?></span>
            </div>
            <div class="card-body">
                <?php if (empty($questions)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No questions added to this test yet.</p>
                        <a href="<?= BASE_URL ?>/officer/tests/<?= $test['id'] ?>/edit" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Add Questions
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">
                                        Question <?= $index + 1 ?>
                                        <span class="badge bg-secondary ms-2">Weight: <?= $question['weight'] ?></span>
                                    </h6>
                                    <span class="badge bg-light text-dark text-capitalize">
                                        <?= str_replace('_', ' ', $question['question_type']) ?>
                                    </span>
                                </div>
                                
                                <p class="card-text"><?= nl2br(htmlspecialchars($question['question_text'])) ?></p>

                                <?php if (!empty($question['answers'])): ?>
                                    <div class="mt-3">
                                        <strong>Answers:</strong>
                                        <ul class="list-group mt-2">
                                            <?php foreach ($question['answers'] as $answer): ?>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <?= htmlspecialchars($answer['answer_text']) ?>
                                                    <span class="badge bg-<?= $answer['score'] > 0 ? 'success' : 'danger' ?> rounded-pill">
                                                        Score: <?= $answer['score'] ?>
                                                    </span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>