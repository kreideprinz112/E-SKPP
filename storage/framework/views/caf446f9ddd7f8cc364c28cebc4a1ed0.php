

<?php $__env->startSection('title','dashboard'); ?>

<?php $__env->startSection('content'); ?>
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">DATA SKPP</h1>
        <a href="/resident/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
          <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data
      </a>
  </div>

  <div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-body">
                 <table class="table table-responsive table-bordered table-hovered">
                    <thead>
                        <tr>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Unit Kerja</th>
                            <th>No SKPP</th>
                            <th>Tanggal Terbit</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <?php if(count($residents) < 1): ?>
                        <tbody>
                            <tr>
                                <td colspan="11">
                                    <p class="pt-3 text-center">Tidak ada data</p>
                                </td>
                            </tr>
                        </tbody>
                    <?php else: ?>
                        <tbody>
                            <?php $__currentLoopData = $residents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($item->nip); ?></td>
                                    <td><?php echo e($item->nama); ?></td>
                                    <td><?php echo e($item->jabatan); ?></td>
                                    <td><?php echo e($item->unit_kerja); ?></td>
                                    <td><?php echo e($item->nomor_skpp); ?></td>
                                    <td><?php echo e($item->tanggal_terbit); ?></td>
                                    <td><?php echo e($item->kategori); ?></td>
                                    <td><?php echo e($item->status); ?></td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="/resident/<?php echo e($item->id); ?>/edit" class="d-inline-block mr-2 btn btn-sm btn-warning">
                                                <i class="fas fa-pen"></i></a>
                                            <button type="button"  class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmationDelete-<?php echo e($item->id); ?>">
                                                <i class="fas fa-eraser"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php echo $__env->make('page.resident.confirmation-delete', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    <?php endif; ?>
                </table>
            </div>
           
        </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\malik\e-skpp\resources\views/page/resident/index.blade.php ENDPATH**/ ?>