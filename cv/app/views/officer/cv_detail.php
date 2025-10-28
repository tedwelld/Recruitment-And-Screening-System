<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">CV Review: <?= htmlspecialchars($cv['applicant_name']) ?></h1>
    <a href="<?= BASE_URL ?>/officer/cv-review" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to CV List
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- CV Sections -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Parsed CV Sections</h5>
                <span class="badge bg-<?= 
                    $cv['status'] === 'valid' ? 'success' : 
                    ($cv['status'] === 'invalid' ? 'danger' : 'warning')
                ?> text-capitalize">
                    Status: <?= $cv['status'] ?>
                </span>
            </div>
            <div class="card-body">
                <?php if (empty($sections)): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        This CV has not been parsed yet. 
                        <a href="#" class="alert-link">Click here to parse now</a>.
                    </div>
                <?php else: ?>
                    <div class="accordion" id="cvSectionsAccordion">
                        <?php foreach ($sections as $index => $section): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading<?= $index ?>">
                                    <button class="accordion-button <?= $index > 0 ? 'collapsed' : '' ?>" 
                                            type="button" data-bs-toggle="collapse" 
                                            data-bs-target="#collapse<?= $index ?>" 
                                            aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" 
                                            aria-controls="collapse<?= $index ?>">
                                        <?= htmlspecialchars($section['section_name']) ?>
                                        <span class="badge bg-<?= 
                                            $section['score'] >= 8 ? 'success' : 
                                            ($section['score'] >= 6 ? 'warning' : 'danger')
                                        ?> ms-2">Score: <?= $section['score'] ?>/10</span>
                                    </button>
                                </h2>
                                <div id="collapse<?= $index ?>" 
                                     class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" 
                                     aria-labelledby="heading<?= $index ?>" 
                                     data-bs-parent="#cvSectionsAccordion">
                                    <div class="accordion-body">
                                        <pre class="mb-0" style="white-space: pre-wrap; font-family: inherit;"><?= htmlspecialchars($section['content']) ?></pre>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Enhanced Scoring Breakdown -->
                    <div class="mt-4 p-4 bg-light rounded">
                        <h6 class="mb-3">CV Scoring Breakdown</h6>
                        
                        <!-- Section Scores -->
                        <div class="row mb-3">
                            <?php foreach ($sections as $section): ?>
                                <div class="col-md-6 mb-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted"><?= htmlspecialchars($section['section_name']) ?></small>
                                        <div>
                                            <span class="badge bg-<?= 
                                                $section['score'] >= 8 ? 'success' : 
                                                ($section['score'] >= 6 ? 'warning' : 'danger')
                                            ?>"><?= $section['score'] ?>/10</span>
                                        </div>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-<?= 
                                            $section['score'] >= 8 ? 'success' : 
                                            ($section['score'] >= 6 ? 'warning' : 'danger')
                                        ?>" style="width: <?= $section['score'] * 10 ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <hr>
                        
                        <!-- Total Score -->
                        <?php 
                        $totalScore = array_sum(array_column($sections, 'score'));
                        $percentage = ($totalScore / 40) * 100;
                        $scoreColor = $percentage >= 70 ? 'success' : ($percentage >= 50 ? 'warning' : 'danger');
                        $scoreText = $percentage >= 70 ? 'Excellent' : ($percentage >= 50 ? 'Good' : 'Needs Improvement');
                        ?>
                        
                        <div class="text-center">
                            <h4 class="mb-2">Overall CV Score</h4>
                            <div class="display-4 fw-bold text-<?= $scoreColor ?> mb-2">
                                <?= $totalScore ?>/40
                            </div>
                            <div class="mb-3">
                                <span class="badge bg-<?= $scoreColor ?> fs-6"><?= $scoreText ?></span>
                                <span class="text-muted">(<?= round($percentage) ?>%)</span>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="progress mb-3" style="height: 12px;">
                                <div class="progress-bar bg-<?= $scoreColor ?> progress-bar-striped" 
                                     style="width: <?= $percentage ?>%">
                                </div>
                            </div>
                            
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Score based on section completeness, content relevance, and formatting quality.
                            </small>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Applicant Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Applicant Information</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <?php if ($cv['profile_pic']): ?>
                        <img src="<?= BASE_URL . '/' . $cv['profile_pic'] ?>" 
                             class="rounded-circle mb-2" width="80" height="80">
                    <?php else: ?>
                        <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-2" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-user text-white fa-2x"></i>
                        </div>
                    <?php endif; ?>
                    <h5><?= htmlspecialchars($cv['applicant_name']) ?></h5>
                </div>
                
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-envelope text-primary me-2"></i>
                        <?= htmlspecialchars($cv['email']) ?>
                    </li>
                    <?php if ($cv['phone']): ?>
                        <li class="mb-2">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <?= htmlspecialchars($cv['phone']) ?>
                        </li>
                    <?php endif; ?>
                    <?php if ($cv['job_title']): ?>
                        <li class="mb-2">
                            <i class="fas fa-briefcase text-primary me-2"></i>
                            Applied for: <?= htmlspecialchars($cv['job_title']) ?>
                        </li>
                    <?php endif; ?>
                    <?php if ($cv['requirements']): ?>
                        <li class="mb-2">
                            <i class="fas fa-list-check text-primary me-2"></i>
                            <small><strong>Job Requirements:</strong> <?= htmlspecialchars(substr($cv['requirements'], 0, 100)) ?>...</small>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <div class="d-grid gap-2">
                    <a href="<?= BASE_URL . '/' . $cv['file_path'] ?>" 
                       target="_blank" class="btn btn-outline-primary">
                        <i class="fas fa-download me-1"></i>Download Original CV
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if ($cv['job_id']): ?>
                        <a href="<?= BASE_URL ?>/officer/rankings?job_id=<?= $cv['job_id'] ?>" 
                           class="btn btn-outline-info">
                            <i class="fas fa-chart-bar me-1"></i>View Job Rankings
                        </a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/officer/applicants/<?= $cv['user_id'] ?>" 
                       class="btn btn-outline-secondary">
                        <i class="fas fa-user me-1"></i>View Applicant Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- CV Status Update -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Update CV Status</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/officer/cv-review/<?= $cv['id'] ?>/update-status">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending" <?= $cv['status'] === 'pending' ? 'selected' : '' ?>>Pending Review</option>
                            <option value="valid" <?= $cv['status'] === 'valid' ? 'selected' : '' ?>>Valid & Approved</option>
                            <option value="invalid" <?= $cv['status'] === 'invalid' ? 'selected' : '' ?>>Invalid - Needs Revision</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="validation_notes" class="form-label">Validation Notes</label>
                        <textarea class="form-control" id="validation_notes" name="validation_notes" 
                                  rows="3" placeholder="Add notes about CV validation, suggestions for improvement, or reasons for status..."><?= htmlspecialchars($cv['validation_notes'] ?? '') ?></textarea>
                        <div class="form-text">
                            These notes will help applicants understand how to improve their CV.
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i>Update CV Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>