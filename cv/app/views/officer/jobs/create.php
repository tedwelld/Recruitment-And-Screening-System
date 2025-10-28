<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Create New Job Posting</h1>
    <a href="<?= BASE_URL ?>/officer/jobs" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Jobs
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/officer/jobs/store">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="title" class="form-label">Job Title *</label>
                        <input type="text" class="form-control" id="title" name="title" required 
                               placeholder="e.g., Senior Software Engineer">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Job Description *</label>
                <textarea class="form-control" id="description" name="description" rows="5" required
                          placeholder="Detailed description of the job role, responsibilities, and expectations..."></textarea>
            </div>

            <div class="mb-3">
                <label for="requirements" class="form-label">Requirements *</label>
                <textarea class="form-control" id="requirements" name="requirements" rows="4" required
                          placeholder="List the required qualifications, skills, and experience..."></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="min_education" class="form-label">Minimum Education</label>
                        <select class="form-select" id="min_education" name="min_education">
                            <option value="">Not specified</option>
                            <option value="High School">High School</option>
                            <option value="Associate Degree">Associate Degree</option>
                            <option value="Bachelor's Degree">Bachelor's Degree</option>
                            <option value="Master's Degree">Master's Degree</option>
                            <option value="PhD">PhD</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="min_experience" class="form-label">Minimum Experience</label>
                        <select class="form-select" id="min_experience" name="min_experience">
                            <option value="">Not specified</option>
                            <option value="No experience">No experience</option>
                            <option value="1-2 years">1-2 years</option>
                            <option value="3-5 years">3-5 years</option>
                            <option value="5-10 years">5-10 years</option>
                            <option value="10+ years">10+ years</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="required_skills" class="form-label">Required Skills (comma separated)</label>
                <input type="text" class="form-control" id="required_skills" name="required_skills"
                       placeholder="e.g., PHP, MySQL, JavaScript, Project Management">
                <div class="form-text">Separate multiple skills with commas</div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="<?= BASE_URL ?>/officer/jobs" class="btn btn-secondary me-md-2">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Create Job Posting
                </button>
            </div>
        </form>
    </div>
</div>