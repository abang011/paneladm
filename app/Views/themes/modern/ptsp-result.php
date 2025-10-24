<div class="card">
	<div class="card-header">
		<h5 class="card-title"><?= $title ?></h5>
	</div>
	
	<div class="card-body">
		<?php helper('html'); ?>
		
		<?php if (!empty($message)) show_message($message); ?>
		
		<a href="<?= base_url('admin/ptsp/create') ?>" class="btn btn-success mb-3">+ Tambah PTSP</a>
		
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th>No</th>
					<th>Nama Meja</th>
					<th>WhatsApp</th>
					<th>Icon</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($ptsp)): ?>
					<?php $no = 1; foreach ($ptsp as $row): ?>
					<tr>
						<td><?= $no++ ?></td>
						<td><?= esc($row['nama_meja']) ?></td>
						<td><?= esc($row['whatsapp']) ?></td>
						<td>
							<?php if ($row['icon']): ?>
								<img src="<?= base_url('uploads/ptsp/'.$row['icon']) ?>" width="50">
							<?php endif; ?>
						</td>
						<td><?= esc($row['status']) ?></td>
						<td>
							<a href="<?= base_url('admin/ptsp/edit/'.$row['id_ptsp']) ?>" class="btn btn-warning btn-sm">Edit</a>
							<a href="<?= base_url('admin/ptsp/delete/'.$row['id_ptsp']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Delete</a>
						</td>
					</tr>
					<?php endforeach; ?>
				<?php else: ?>
					<tr>
						<td colspan="6" class="text-center">Belum ada data</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>
