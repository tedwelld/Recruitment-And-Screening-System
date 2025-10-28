<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Create New Test</h1>
    <a href="<?= BASE_URL ?>/officer/tests" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Tests
    </a>
</div>

<form method="POST" action="<?= BASE_URL ?>/officer/tests/store" id="testForm">
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Test Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="job_id" class="form-label">Associated Job *</label>
                        <select class="form-select" id="job_id" name="job_id" required>
                            <option value="">Select a job...</option>
                            <?php foreach ($jobs as $job): ?>
                                <option value="<?= $job['id'] ?>"><?= htmlspecialchars($job['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Test Title *</label>
                        <input type="text" class="form-control" id="title" name="title" required 
                               placeholder="e.g., Technical Skills Assessment">
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Test Type *</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="aptitude">Aptitude Test</option>
                            <option value="personality">Personality Test</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" 
                                  placeholder="Describe what this test assesses..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="time_limit" class="form-label">Time Limit (minutes)</label>
                                <input type="number" class="form-control" id="time_limit" name="time_limit" 
                                       min="0" value="0" placeholder="0 for no limit">
                                <div class="form-text">Set to 0 for no time limit</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="passing_score" class="form-label">Passing Score</label>
                                <input type="number" class="form-control" id="passing_score" name="passing_score" 
                                       min="0" max="100" value="60">
                                <div class="form-text">Minimum score required to pass</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Test Questions</h5>
                    <button type="button" class="btn btn-sm btn-primary" id="addQuestion">
                        <i class="fas fa-plus me-1"></i>Add Question
                    </button>
                </div>
                <div class="card-body">
                    <div id="questionsContainer">
                        <!-- Questions will be added here dynamically -->
                    </div>
                    
                    <?php if (empty($jobs)): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            You need to create a job first before you can create tests.
                            <a href="<?= BASE_URL ?>/officer/jobs/create" class="alert-link">Create a job here</a>.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
        <a href="<?= BASE_URL ?>/officer/tests" class="btn btn-secondary me-md-2">Cancel</a>
        <button type="submit" class="btn btn-primary" <?= empty($jobs) ? 'disabled' : '' ?>>
            <i class="fas fa-save me-1"></i>Create Test
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const questionsContainer = document.getElementById('questionsContainer');
    const addQuestionButton = document.getElementById('addQuestion');
    let questionCount = 0;

    function addQuestion() {
        questionCount++;
        const questionHtml = `
            <div class="card mb-3 question-card" data-question-index="${questionCount}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Question #${questionCount}</h6>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-question">
                            <i class="fas fa-times"></i> Remove
                        </button>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Question Text *</label>
                        <textarea class="form-control" name="questions[${questionCount}][text]" 
                                  rows="2" placeholder="Enter your question here..." required></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Question Type</label>
                            <select class="form-select" name="questions[${questionCount}][type]">
                                <option value="multiple_choice">Multiple Choice</option>
                                <option value="true_false">True/False</option>
                                <option value="short_answer">Short Answer</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Weight</label>
                            <input type="number" class="form-control" name="questions[${questionCount}][weight]" 
                                   value="1" min="1" max="10">
                        </div>
                    </div>

                    <div class="answers-section">
                        <label class="form-label">Answers</label>
                        <div class="answers-container" data-question="${questionCount}">
                            <div class="answer-item mb-2">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="questions[${questionCount}][answers][0][text]" 
                                           placeholder="Answer text" required>
                                    <input type="number" class="form-control" name="questions[${questionCount}][answers][0][score]" 
                                           placeholder="Score" value="0" required>
                                    <button type="button" class="btn btn-outline-danger remove-answer">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary add-answer" data-question="${questionCount}">
                            <i class="fas fa-plus me-1"></i>Add Answer
                        </button>
                    </div>
                </div>
            </div>
        `;
        questionsContainer.insertAdjacentHTML('beforeend', questionHtml);
    }

    addQuestionButton.addEventListener('click', addQuestion);

    questionsContainer.addEventListener('click', function(e) {
        // Remove question
        if (e.target.classList.contains('remove-question') || e.target.closest('.remove-question')) {
            const btn = e.target.classList.contains('remove-question') ? e.target : e.target.closest('.remove-question');
            if (questionsContainer.querySelectorAll('.question-card').length > 1) {
                btn.closest('.question-card').remove();
            } else {
                alert('You must have at least one question.');
            }
        }

        // Remove answer
        if (e.target.classList.contains('remove-answer') || e.target.closest('.remove-answer')) {
            const btn = e.target.classList.contains('remove-answer') ? e.target : e.target.closest('.remove-answer');
            const answersContainer = btn.closest('.answers-container');
            if (answersContainer.querySelectorAll('.answer-item').length > 1) {
                btn.closest('.answer-item').remove();
            } else {
                alert('You must have at least one answer.');
            }
        }

        // Add answer
        if (e.target.classList.contains('add-answer') || e.target.closest('.add-answer')) {
            const btn = e.target.classList.contains('add-answer') ? e.target : e.target.closest('.add-answer');
            const questionIndex = btn.getAttribute('data-question');
            const answersContainer = btn.previousElementSibling;
            const answerCount = answersContainer.querySelectorAll('.answer-item').length;
            
            const answerHtml = `
                <div class="answer-item mb-2">
                    <div class="input-group">
                        <input type="text" class="form-control" name="questions[${questionIndex}][answers][${answerCount}][text]" 
                               placeholder="Answer text" required>
                        <input type="number" class="form-control" name="questions[${questionIndex}][answers][${answerCount}][score]" 
                               placeholder="Score" value="0" required>
                        <button type="button" class="btn btn-outline-danger remove-answer">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            answersContainer.insertAdjacentHTML('beforeend', answerHtml);
        }
    });

    // Add initial question
    addQuestion();
});
</script>

<style>
.question-card {
    border-left: 4px solid #007bff;
}
.answer-item .input-group {
    flex-wrap: nowrap;
}
.answer-item .form-control {
    flex: 1;
}
</style>