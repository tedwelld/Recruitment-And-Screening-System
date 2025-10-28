<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Test Results: <?= htmlspecialchars($test['title']) ?></h1>
    <a href="<?= BASE_URL ?>/applicant/tests" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Tests
    </a>
</div>

<!-- Results Summary -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center py-3">
                <h6 class="card-title mb-1">Score</h6>
                <h3 class="mb-0"><?= $percentage_score ?>%</h3>
                <small><?= $user_score ?>/<?= $max_possible_score ?> points</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card <?= $percentage_score >= $passing_score ? 'bg-success' : 'bg-danger' ?> text-white">
            <div class="card-body text-center py-3">
                <h6 class="card-title mb-1">Status</h6>
                <h3 class="mb-0"><?= $percentage_score >= $passing_score ? 'PASSED' : 'FAILED' ?></h3>
                <small>Required: <?= $passing_score ?>%</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center py-3">
                <h6 class="card-title mb-1">Correct Answers</h6>
                <h3 class="mb-0"><?= $correct_answers ?>/<?= $total_questions ?></h3>
                <small><?= $total_questions > 0 ? round(($correct_answers / $total_questions) * 100) : 0 ?>% correct</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body text-center py-3">
                <h6 class="card-title mb-1">Performance</h6>
                <h3 class="mb-0">
                    <?php
                    $performance = '';
                    if ($percentage_score >= 90) $performance = 'Excellent';
                    elseif ($percentage_score >= 80) $performance = 'Very Good';
                    elseif ($percentage_score >= 70) $performance = 'Good';
                    elseif ($percentage_score >= 60) $performance = 'Average';
                    else $performance = 'Needs Improvement';
                    echo $performance;
                    ?>
                </h3>
                <small>Based on your score</small>
            </div>
        </div>
    </div>
</div>

<!-- Score Breakdown -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Score Breakdown</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Test Statistics:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-question-circle text-primary me-2"></i>
                        <strong>Total Questions:</strong> <?= $total_questions ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Correct Answers:</strong> <?= $correct_answers ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-times-circle text-danger me-2"></i>
                        <strong>Incorrect Answers:</strong> <?= $total_questions - $correct_answers ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-percentage text-info me-2"></i>
                        <strong>Accuracy Rate:</strong> <?= $total_questions > 0 ? round(($correct_answers / $total_questions) * 100) : 0 ?>%
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Scoring Details:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-star text-warning me-2"></i>
                        <strong>Your Score:</strong> <?= $user_score ?> points
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-bullseye text-secondary me-2"></i>
                        <strong>Max Possible:</strong> <?= $max_possible_score ?> points
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-flag text-primary me-2"></i>
                        <strong>Passing Score:</strong> <?= $passing_score ?>%
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-trophy text-success me-2"></i>
                        <strong>Your Percentage:</strong> <?= $percentage_score ?>%
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Progress Bars -->
        <div class="mt-3">
            <div class="mb-2">
                <small><strong>Overall Score:</strong> <?= $percentage_score ?>%</small>
                <div class="progress" style="height: 12px;">
                    <div class="progress-bar bg-<?= $percentage_score >= $passing_score ? 'success' : 'danger' ?>" 
                         style="width: <?= $percentage_score ?>%">
                    </div>
                </div>
            </div>
            <div class="mb-2">
                <small><strong>Passing Threshold:</strong> <?= $passing_score ?>%</small>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-warning" style="width: <?= $passing_score ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Results -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Question Breakdown</h5>
    </div>
    <div class="card-body">
        <?php foreach ($questions as $index => $questionData): ?>
            <div class="card mb-3 <?= $questionData['is_correct'] ? 'border-success' : 'border-danger' ?>">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Question <?= $index + 1 ?></h6>
                    <div>
                        <span class="badge bg-<?= $questionData['is_correct'] ? 'success' : 'danger' ?> me-2">
                            <?= $questionData['is_correct'] ? 'Correct' : 'Incorrect' ?>
                        </span>
                        <span class="badge bg-secondary">
                            Points: <?= $questionData['user_response']['score'] ?? 0 ?>/<?= $questionData['question']['weight'] ?>
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <p class="card-text"><strong><?= htmlspecialchars($questionData['question']['question_text']) ?></strong></p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Your Answer:</h6>
                            <div class="alert <?= $questionData['is_correct'] ? 'alert-success' : 'alert-danger' ?>">
                                <?php if ($questionData['user_response']): ?>
                                    <?= htmlspecialchars($questionData['user_response']['answer_text']) ?>
                                <?php else: ?>
                                    <span class="text-muted">No answer provided</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if (!$questionData['is_correct']): ?>
                            <div class="col-md-6">
                                <h6>Correct Answer:</h6>
                                <div class="alert alert-success">
                                    <?php 
                                    $correctAnswer = null;
                                    foreach ($questionData['question']['answers'] as $answer) {
                                        if ($answer['score'] > 0) {
                                            $correctAnswer = $answer;
                                            break;
                                        }
                                    }
                                    echo $correctAnswer ? htmlspecialchars($correctAnswer['answer_text']) : 'No correct answer specified';
                                    ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Performance Feedback -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-lightbulb me-2 text-warning"></i>Performance Feedback</h5>
    </div>
    <div class="card-body">
        <?php if ($percentage_score >= $passing_score): ?>
            <div class="alert alert-success">
                <h6><i class="fas fa-check-circle me-2"></i>Excellent Work!</h6>
                <p class="mb-0">
                    You have successfully passed this test with a score of <?= $percentage_score ?>%. 
                    You answered <?= $correct_answers ?> out of <?= $total_questions ?> questions correctly. 
                    Your results have been recorded and will be considered in the recruitment process.
                </p>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                <h6><i class="fas fa-exclamation-triangle me-2"></i>Areas for Improvement</h6>
                <p class="mb-0">
                    Your score of <?= $percentage_score ?>% is below the required passing score of <?= $passing_score ?>%. 
                    You answered <?= $correct_answers ?> out of <?= $total_questions ?> questions correctly. 
                    Consider reviewing the material and practicing similar questions for future opportunities.
                </p>
            </div>
        <?php endif; ?>
        
        <div class="row mt-3">
            <div class="col-md-6">
                <h6>Next Steps:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-briefcase text-primary me-2"></i>
                        Continue applying for other positions
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-file-alt text-success me-2"></i>
                        Keep your CV updated with new skills
                    </li>
                    <li>
                        <i class="fas fa-clipboard-list text-info me-2"></i>
                        Prepare for upcoming tests and interviews
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Test Information:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-calendar text-primary me-2"></i>
                        Completed: <?= date('F j, Y g:i A', strtotime($attempt['completed_at'])) ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-clock text-success me-2"></i>
                        Test Type: <?= ucfirst($test['type']) ?>
                    </li>
                    <li>
                        <i class="fas fa-building text-info me-2"></i>
                        Job: <?= htmlspecialchars($test['job_title']) ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>