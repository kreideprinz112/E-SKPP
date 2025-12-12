<!-- Modal -->
<div class="modal fade" id="confirmationDelete-<?php echo e($item->id); ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="confirmationDeleteLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="/resident/<?php echo e($item->id); ?>" method="post">
        <?php echo csrf_field(); ?>
        <?php echo method_field('delete'); ?>
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fs-5" id="confirmationDeleteLabel">Konfirmasi Penghapusan Data</h5>
            <button type="button" class="btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
          </div>
          <div class="modal-body">
            <span>Apakah anda yakin untuk menghapus data ini?</span>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" class="btn btn-outline-danger">Ya, Hapus</button>
          </div>
        </div>
    </form>
  </div>
</div><?php /**PATH C:\Users\malik\e-skpp\resources\views/page/resident/confirmation-delete.blade.php ENDPATH**/ ?>