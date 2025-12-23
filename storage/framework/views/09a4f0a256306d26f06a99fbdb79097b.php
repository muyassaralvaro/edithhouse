<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?php echo e(route('home')); ?>" class="brand-link">
        <img src="<?php echo e(asset('img/logohijau.jpeg')); ?>" alt="Edith House" class="brand-image img-circle elevation-3" style="opacity: 1; border: 2px solid rgba(255,255,255,0.3);">
        <span class="brand-text font-weight-bold">Edith House</span>
    </a>
    
    <div class="sidebar">
        <nav class="mt-3">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->is('dashboard') && !request()->segment(2) ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                
                <?php
                    $role = session('role', 'user');
                ?>
                
                <?php if(in_array($role, ['admin', 'superadmin', 'owner'])): ?>
                    <li class="nav-header mt-3">DATA MANAGEMENT</li>
                    
                    <li class="nav-item">
                        <a href="<?php echo e(route('dashboard.table', 'pelanggan')); ?>" class="nav-link <?php echo e(request()->segment(2) == 'pelanggan' ? 'active' : ''); ?>">
                            <i class="nav-icon fas fa-user"></i>
                            <p>Pelanggan</p>
                        </a>
                    </li>
                    
                    <?php if(in_array($role, ['superadmin', 'owner'])): ?>
                        <li class="nav-item">
                            <a href="<?php echo e(route('dashboard.table', 'pegawai')); ?>" class="nav-link <?php echo e(request()->segment(2) == 'pegawai' ? 'active' : ''); ?>">
                                <i class="nav-icon fas fa-user-tie"></i>
                                <p>Pegawai</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="<?php echo e(route('dashboard.table', 'pemasok')); ?>" class="nav-link <?php echo e(request()->segment(2) == 'pemasok' ? 'active' : ''); ?>">
                                <i class="nav-icon fas fa-truck"></i>
                                <p>Pemasok</p>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-header mt-3">INVENTORY</li>
                    
                    <li class="nav-item">
                        <a href="<?php echo e(route('dashboard.table', 'item')); ?>" class="nav-link <?php echo e(request()->segment(2) == 'item' ? 'active' : ''); ?>">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Item</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="<?php echo e(route('dashboard.table', 'bahan_baku')); ?>" class="nav-link <?php echo e(request()->segment(2) == 'bahan_baku' ? 'active' : ''); ?>">
                            <i class="nav-icon fas fa-cube"></i>
                            <p>Bahan Baku</p>
                        </a>
                    </li>
                    
                    <li class="nav-header mt-3">TRANSACTIONS</li>
                    
                    <li class="nav-item">
                        <a href="<?php echo e(route('dashboard.table', 'invoice')); ?>" class="nav-link <?php echo e(request()->segment(2) == 'invoice' ? 'active' : ''); ?>">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Invoice</p>
                        </a>
                    </li>
                    
                    <?php if(in_array($role, ['admin', 'superadmin', 'owner'])): ?>
                        <li class="nav-item">
                            <a href="<?php echo e(route('dashboard.table', 'pasok')); ?>" class="nav-link <?php echo e(request()->segment(2) == 'pasok' ? 'active' : ''); ?>">
                                <i class="nav-icon fas fa-warehouse"></i>
                                <p>Pasok</p>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php elseif($role === 'user'): ?>
                    <li class="nav-header mt-3">TRANSACTIONS</li>
                    
                    <li class="nav-item">
                        <a href="<?php echo e(route('dashboard.table', 'invoice')); ?>" class="nav-link <?php echo e(request()->segment(2) == 'invoice' ? 'active' : ''); ?>">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Invoice</p>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</aside>

<?php /**PATH C:\laragon\www\edithhouse\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>