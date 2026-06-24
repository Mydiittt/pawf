<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBlog - Settings</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />
</head>

<body>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">MyBlog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/post') ?>">Blog</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <?php if (logged_in()): ?>
                        <li class="nav-item">
                            <a href="<?= base_url('admin/post/new') ?>" class="btn btn-primary btn-sm ms-2">New Post</a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('admin/setting') ?>" class="btn btn-info btn-sm ms-2">Setting</a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm ms-2">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="<?= base_url('login') ?>" class="btn btn-success btn-sm ms-2">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="p-5 mb-4 bg-gradient-header">
        <div class="container py-5">
            <h1 class="display-5 fw-bold text-white">⚙️ Blog Settings</h1>
            <p class="text-white-50">Manage your blog configuration and preferences</p>
        </div>
    </div>

    <div class="container py-5">
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8">
                <!-- General Settings Card -->
                <div class="card settings-card mb-4">
                    <div class="card-header bg-gradient-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-gear"></i> General Settings</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('admin/setting') ?>" method="post">
                            <div class="mb-3">
                                <label for="blog_title" class="form-label fw-bold">Blog Title</label>
                                <input type="text" class="form-control form-input" id="blog_title" name="blog_title" 
                                    value="<?= $settings['blog_title'] ?>" placeholder="Enter your blog title" required>
                                <small class="text-muted">This is the main title of your blog</small>
                            </div>

                            <div class="mb-3">
                                <label for="blog_description" class="form-label fw-bold">Blog Description</label>
                                <textarea class="form-control form-input" id="blog_description" name="blog_description" 
                                    rows="3" placeholder="Enter blog description"><?= $settings['blog_description'] ?></textarea>
                                <small class="text-muted">A brief description of your blog content</small>
                            </div>

                            <div class="mb-3">
                                <label for="posts_per_page" class="form-label fw-bold">Posts Per Page</label>
                                <input type="number" class="form-control form-input" id="posts_per_page" name="posts_per_page" 
                                    value="<?= $settings['posts_per_page'] ?>" min="1" max="100" required>
                                <small class="text-muted">Number of posts to display per page</small>
                            </div>

                            <hr>
                            <h6 class="mb-3 fw-bold">Features</h6>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="enable_comments" name="enable_comments" 
                                    <?= $settings['enable_comments'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="enable_comments">
                                    <strong>Enable Comments</strong>
                                    <br><small class="text-muted">Allow visitors to comment on your posts</small>
                                </label>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="enable_search" name="enable_search" 
                                    <?= $settings['enable_search'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="enable_search">
                                    <strong>Enable Search</strong>
                                    <br><small class="text-muted">Show search functionality on the blog</small>
                                </label>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-check-circle"></i> Save Changes
                                </button>
                                <a href="<?= base_url('admin/post') ?>" class="btn btn-secondary btn-lg">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar Info Cards -->
            <div class="col-lg-4">
                <!-- Info Card 1 -->
                <div class="card info-card mb-3">
                    <div class="card-body text-center">
                        <div class="icon-box mb-2">📝</div>
                        <h6 class="card-title fw-bold">Blog Title</h6>
                        <p class="card-text text-muted small"><?= $settings['blog_title'] ?></p>
                    </div>
                </div>

                <!-- Info Card 2 -->
                <div class="card info-card mb-3">
                    <div class="card-body text-center">
                        <div class="icon-box mb-2">📄</div>
                        <h6 class="card-title fw-bold">Posts Per Page</h6>
                        <p class="card-text text-muted small"><?= $settings['posts_per_page'] ?> posts</p>
                    </div>
                </div>

                <!-- Info Card 3 -->
                <div class="card info-card mb-3">
                    <div class="card-body text-center">
                        <div class="icon-box mb-2">
                            <?= $settings['enable_comments'] ? '✅' : '❌' ?>
                        </div>
                        <h6 class="card-title fw-bold">Comments</h6>
                        <p class="card-text text-muted small">
                            <?= $settings['enable_comments'] ? 'Enabled' : 'Disabled' ?>
                        </p>
                    </div>
                </div>

                <!-- Info Card 4 -->
                <div class="card info-card mb-3">
                    <div class="card-body text-center">
                        <div class="icon-box mb-2">
                            <?= $settings['enable_search'] ? '✅' : '❌' ?>
                        </div>
                        <h6 class="card-title fw-bold">Search</h6>
                        <p class="card-text text-muted small">
                            <?= $settings['enable_search'] ? 'Enabled' : 'Disabled' ?>
                        </p>
                    </div>
                </div>

                <!-- Help Card -->
                <div class="card help-card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold mb-3">💡 Tips</h6>
                        <ul class="small text-muted ps-3 mb-0">
                            <li>Use a descriptive blog title</li>
                            <li>Keep descriptions concise</li>
                            <li>Adjust posts per page for better performance</li>
                            <li>Enable features based on your needs</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
