<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Profile</h1>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <!-- Profile Card -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <?php if ($user['profile_pic']): ?>
                    <img src="<?= BASE_URL . '/' . $user['profile_pic'] ?>" 
                         class="rounded-circle mb-3" width="150" height="150" 
                         style="object-fit: cover;">
                <?php else: ?>
                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 150px; height: 150px;">
                        <i class="fas fa-user-graduate text-white fa-4x"></i>
                    </div>
                <?php endif; ?>
                
                <h4><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h4>
                <p class="text-muted mb-1">
                    <i class="fas fa-user-graduate me-1"></i>Job Applicant
                </p>
                <p class="text-muted mb-1">
                    <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($user['email']) ?>
                </p>
                <?php if ($user['phone']): ?>
                    <p class="text-muted">
                        <i class="fas fa-phone me-1"></i><?= htmlspecialchars($user['phone']) ?>
                    </p>
                <?php endif; ?>
                
                <div class="mt-3">
                    <span class="badge bg-primary">
                        <i class="fas fa-user me-1"></i>Active Applicant
                    </span>
                </div>
            </div>
        </div>

        <!-- Account Information -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Account Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <small class="text-muted">Member Since</small>
                    <div>
                        <i class="fas fa-calendar me-1 text-primary"></i>
                        <?= date('F j, Y', strtotime($user['created_at'])) ?>
                    </div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">User ID</small>
                    <div>
                        <i class="fas fa-id-card me-1 text-primary"></i>
                        #<?= $user['id'] ?>
                    </div>
                </div>
                <div>
                    <small class="text-muted">Last Login</small>
                    <div>
                        <i class="fas fa-clock me-1 text-primary"></i>
                        <?= date('M j, Y g:i A') ?> (Current)
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Edit Profile Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Profile Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/applicant/profile/update" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                   value="<?= htmlspecialchars($user['first_name']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                   value="<?= htmlspecialchars($user['last_name']) ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="<?= htmlspecialchars($user['phone']) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="profile_pic" class="form-label">Profile Picture</label>
                        <input type="file" class="form-control" id="profile_pic" name="profile_pic" 
                               accept="image/jpeg, image/png, image/gif, image/webp">
                        <div class="form-text">
                            Upload a new profile picture (JPEG, PNG, GIF, WebP). Max size: 2MB.
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3">Change Password</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        </div>
                    </div>
                    <div class="form-text mb-3">
                        Leave password fields blank if you don't want to change your password.
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Profile
                        </button>
                        <a href="<?= BASE_URL ?>/applicant/dashboard" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= BASE_URL ?>/applicant/cv" class="btn btn-outline-primary">
                        <i class="fas fa-file-alt me-1"></i>Manage CV
                    </a>
                    <a href="<?= BASE_URL ?>/applicant/jobs" class="btn btn-outline-success">
                        <i class="fas fa-briefcase me-1"></i>Browse Jobs
                    </a>
                    <a href="<?= BASE_URL ?>/logout" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>