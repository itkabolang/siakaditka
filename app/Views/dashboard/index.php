<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>

<?php $role_id = session()->get('role_id'); ?>

<?php if ($role_id == 8): // Dashboard khusus Mahasiswa ?>
    <h1 class="page-title">Dashboard Mahasiswa</h1>

    <div style="margin-top: 2rem;" class="stat-card glass">
        <div>
            <h2 style="margin-bottom: 0.5rem; color: var(--text-main);">Selamat Datang di Portal Akademik!</h2>
            <p style="color: var(--text-muted); line-height: 1.6;">Anda login sebagai Mahasiswa. Jangan lupa untuk mengisi Kartu Rencana Studi (KRS) pada semester aktif ini agar Anda terdaftar pada kelas perkuliahan dan dapat mengikuti perkuliahan dengan baik.</p>
            <br>
            <a href="<?= base_url('krs') ?>" class="btn btn-primary"><i class='bx bx-edit'></i> Isi KRS Sekarang</a>
        </div>
    </div>
<?php else: // Dashboard Admin/Dosen ?>
    <h1 class="page-title">Dashboard</h1>

    <div class="card-grid">
        <!-- Card 1 -->
        <div class="stat-card glass">
            <div class="stat-icon blue">
                <i class='bx bx-user'></i>
            </div>
            <div class="stat-details">
                <h3>Total Mahasiswa</h3>
                <h2>1,245</h2>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="stat-card glass">
            <div class="stat-icon indigo">
                <i class='bx bx-chalkboard'></i>
            </div>
            <div class="stat-details">
                <h3>Total Dosen</h3>
                <h2>86</h2>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="stat-card glass">
            <div class="stat-icon red">
                <i class='bx bx-buildings'></i>
            </div>
            <div class="stat-details">
                <h3>Program Studi</h3>
                <h2>12</h2>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="stat-card glass">
            <div class="stat-icon green">
                <i class='bx bx-calendar-check'></i>
            </div>
            <div class="stat-details">
                <h3>Tahun Akademik</h3>
                <h2>2023/2024 Ganjil</h2>
            </div>
        </div>
    </div>

    <div style="margin-top: 2rem;" class="stat-card glass">
        <div>
            <h2 style="margin-bottom: 0.5rem; color: var(--text-main);">Selamat Datang di siAkad ITKA</h2>
            <p style="color: var(--text-muted); line-height: 1.6;">Sistem Informasi Akademik Institut Teknologi dan Bisnis Karya (ITKA). Template kustom ini dirancang khusus dengan mengutamakan estetika premium, kecepatan, dan responsivitas untuk memudahkan pengelolaan data kampus Anda.</p>
            <br>
            <a href="#" class="btn btn-primary">Mulai Mengelola</a>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
