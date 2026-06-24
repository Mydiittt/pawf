<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,
initial-scale=1.0">
    <title>MyBlog</title>
    <!-- Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="<? base_url('css/bootstrap.min.css') ?>" />
      -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />

</head>

<body>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top
bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?=
                                            base_url() ?>">MyBlog</a>
            <button class="navbar-toggler"
                type="button" data-bs-toggle="collapse" data-bstarget="#navbarNav" aria-controls="navbarNav" ariaexpanded="false" aria-label="Toggle navigation">
                <span class="navbar-togglericon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link
active" aria-current="page" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= base_url('about') ?>">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= base_url('post') ?>">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= base_url('contact') ?>">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= base_url('faqs') ?>">FAQ</a>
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
            <h1 class="display-5 fw-bold text-white">🏠 Selamat Datang</h1>
            <p class="text-white-50">Welcome to My Blog - Share your thoughts and ideas</p>
-->
            <!-- <button class="btn btn-primary btn-sm"
type="button">Read more</button> -->
        </div>
    </div>