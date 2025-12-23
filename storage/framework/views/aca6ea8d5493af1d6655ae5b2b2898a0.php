<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button" style="color: #667eea; font-size: 1.2rem;">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>
    
    <ul class="navbar-nav ml-auto">
        <?php if(session('login')): ?>
            <li class="nav-item d-flex align-items-center">
                <span class="nav-link" style="color: #667eea !important; font-weight: 600;">
                    <i class="fas fa-user-circle me-1"></i>
                    <span class="d-none d-md-inline"><?php echo e(session('nama_pegawai')); ?></span>
                    <span class="badge badge-light ml-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem;">
                        <?php echo e(strtoupper(session('role', 'user'))); ?>

                    </span>
                </span>
            </li>
        <?php endif; ?>
        <li class="nav-item d-flex align-items-center">
            <a class="nav-link" href="<?php echo e(route('home')); ?>">
                <i class="fas fa-home me-1"></i> 
                <span class="d-none d-md-inline">Home</span>
            </a>
        </li>
        <?php if(session('login')): ?>
        <li class="nav-item d-flex align-items-center">
            <a class="nav-link" href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); Swal.fire({title: 'Logout?', text: 'Apakah Anda yakin ingin logout?', icon: 'question', showCancelButton: true, confirmButtonColor: '#f5576c', cancelButtonColor: '#6c757d', confirmButtonText: 'Ya, Logout'}).then((result) => { if (result.isConfirmed) { window.location.href = '<?php echo e(route('logout')); ?>'; } });">
                <i class="fas fa-sign-out-alt me-1"></i> 
                <span class="d-none d-md-inline">Logout</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>
</nav>

<?php /**PATH C:\laragon\www\edithhouse\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>