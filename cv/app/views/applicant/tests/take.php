<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Take Test: <?= htmlspecialchars($test['title']) ?></h1>
    <?php if ($timeRemaining): ?>
        <div class="alert alert-warning mb-0">
            <i class="fas fa-clock me-1"></i>
            Time Remaining: <span id="timer"><?= gmdate("H:i:s", $timeRemaining) ?></span>
        </div>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Test Instructions -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Test Instructions</h5>
            </div>
            <div class="card-body">
                <p><?= htmlspecialchars($test['description']) ?></p>
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="fas fa-question-circle me-1"></i>
                            <strong>Questions:</strong> <?= count($questions) ?>
                        </small>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            <strong>Time Limit:</strong> 
                            <?= $test['time_limit'] ? $test['time_limit'] . ' minutes' : 'No time limit' ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Questions -->
        <form method="POST" action="<?= BASE_URL ?>/applicant/tests/<?= $test['id'] ?>/submit" id="testForm">
            <?php foreach ($questions as $index => $question): ?>
                <div class="card mb-4 question-card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            Question <?= $index + 1 ?>
                            <?php if ($question['is_required']): ?>
                                <span class="text-danger">*</span>
                            <?php endif; ?>
                            <span class="badge bg-secondary ms-2">Weight: <?= $question['weight'] ?></span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?= htmlspecialchars($question['question_text']) ?></p>
                        
                        <?php if ($question['question_type'] === 'multiple_choice'): ?>
                            <div class="form-group">
                                <?php foreach ($question['answers'] as $answer): ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="question_<?= $question['id'] ?>" 
                                               id="answer_<?= $answer['id'] ?>" 
                                               value="<?= $answer['id'] ?>"
                                               <?= isset($existingResponses[$question['id']]) && $existingResponses[$question['id']] == $answer['id'] ? 'checked' : '' ?>
                                               <?= $question['is_required'] ? 'required' : '' ?>>
                                        <label class="form-check-label" for="answer_<?= $answer['id'] ?>">
                                            <?= htmlspecialchars($answer['answer_text']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($question['question_type'] === 'true_false'): ?>
                            <div class="form-group">
                                <?php foreach ($question['answers'] as $answer): ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="question_<?= $question['id'] ?>" 
                                               id="answer_<?= $answer['id'] ?>" 
                                               value="<?= $answer['id'] ?>"
                                               <?= isset($existingResponses[$question['id']]) && $existingResponses[$question['id']] == $answer['id'] ? 'checked' : '' ?>
                                               <?= $question['is_required'] ? 'required' : '' ?>>
                                        <label class="form-check-label" for="answer_<?= $answer['id'] ?>">
                                            <?= htmlspecialchars($answer['answer_text']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($question['question_type'] === 'short_answer'): ?>
                            <div class="form-group">
                                <textarea class="form-control" 
                                          name="question_<?= $question['id'] ?>" 
                                          rows="3" 
                                          placeholder="Type your answer here..."
                                          <?= $question['is_required'] ? 'required' : '' ?>><?= isset($existingResponses[$question['id']]) ? htmlspecialchars($existingResponses[$question['id']]) : '' ?></textarea>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="card">
                <div class="card-body text-center">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-paper-plane me-2"></i>Submit Test
                    </button>
                    <p class="text-muted mt-2">
                        <small>Once submitted, you cannot change your answers.</small>
                    </p>
                </div>
            </div>
        </form>
    </div>

    <div class="col-md-4">
        <!-- Test Progress -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-tasks me-2"></i>Test Progress</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Questions Answered</small>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" 
                             style="width: <?= count($existingResponses) / count($questions) * 100 ?>%">
                        </div>
                    </div>
                    <small class="text-muted">
                        <?= count($existingResponses) ?> of <?= count($questions) ?> answered
                    </small>
                </div>
                
                <!-- Question Navigation -->
                <div class="question-navigation">
                    <small class="text-muted d-block mb-2">Jump to Question:</small>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($questions as $index => $question): ?>
                            <a href="#question_<?= $question['id'] ?>" 
                               class="btn btn-sm <?= isset($existingResponses[$question['id']]) ? 'btn-success' : 'btn-outline-secondary' ?>"
                               style="width: 35px; height: 35px;">
                                <?= $index + 1 ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Information -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-cog me-2"></i>Test Information</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <small class="text-muted">Test Type:</small>
                        <div>
                            <span class="badge bg-info text-capitalize">
                                <?= $test['type'] ?>
                            </span>
                        </div>
                    </li>
                    <li class="mb-2">
                        <small class="text-muted">Passing Score:</small>
                        <div><?= $test['passing_score'] ?>%</div>
                    </li>
                    <li class="mb-2">
                        <small class="text-muted">Job Position:</small>
                        <div><?= htmlspecialchars($test['job_title']) ?></div>
                    </li>
                    <li>
                        <small class="text-muted">Started At:</small>
                        <div><?= date('M j, Y g:i A', strtotime($attempt['started_at'])) ?></div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php if ($timeRemaining): ?>
<script>
// Timer functionality
function startTimer(duration, display) {
    let timer = duration, hours, minutes, seconds;
    
    const interval = setInterval(function () {
        hours = parseInt(timer / 3600, 10);
        minutes = parseInt((timer % 3600) / 60, 10);
        seconds = parseInt(timer % 60, 10);

        hours = hours < 10 ? "0" + hours : hours;
        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        display.textContent = hours + ":" + minutes + ":" + seconds;

        if (--timer < 0) {
            clearInterval(interval);
            display.textContent = "Time's Up!";
            document.getElementById('testForm').submit();
        }
    }, 1000);
}

window.onload = function () {
    const timeRemaining = <?= $timeRemaining ?>;
    const display = document.querySelector('#timer');
    startTimer(timeRemaining, display);
};
</script>
<?php endif; ?>

<style>
.question-card {
    border-left: 4px solid #007bff;
}

.question-navigation .btn {
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
}
</style>