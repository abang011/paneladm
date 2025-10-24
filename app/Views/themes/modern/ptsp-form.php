<div class="card">
	<div class="card-header">
		<h5 class="card-title"><?= $title ?></h5>
	</div>
	
	<div class="card-body">
		<?php helper('html'); ?>
		
		<?php if (!empty($message)) show_message($message); ?>
		
		<form method="post" action="<?= current_url() ?>" enctype="multipart/form-data">
			
			<div class="row mb-3">
				<div class="col-sm-2">
					<label for="nama_meja">Nama Meja</label>
				</div>
				<div class="col-sm-6">
					<input type="text" name="nama_meja" id="nama_meja" value="<?= @$ptsp['nama_meja'] ?>" class="form-control" required>
				</div>
			</div>

			<div class="row mb-3">
				<div class="col-sm-2">
					<label for="whatsapp">WhatsApp</label>
				</div>
				<div class="col-sm-6">
					<input type="text" name="whatsapp" id="whatsapp" value="<?= @$ptsp['whatsapp'] ?>" class="form-control" placeholder="628xxxxxxx" required>
				</div>
			</div>

			<div class="row mb-3">
				<div class="col-sm-2">
					<label for="icon">Icon</label>
				</div>
				<div class="col-sm-6">
					<input type="file" name="icon" id="icon" class="form-control" accept="image/*" <?= empty($ptsp['icon']) ? 'required' : '' ?>>
					<?php if (!empty($ptsp['icon'])): ?>
						<div class="mt-2">
							<img src="<?= base_url('uploads/ptsp/'.$ptsp['icon']) ?>" width="100" class="img-thumbnail">
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="row mb-3">
				<div class="col-sm-2">
					<label for="status">Status</label>
				</div>
				<div class="col-sm-6">
					<select name="status" id="status" class="form-control">
						<option value="aktif" <?= (@$ptsp['status'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
						<option value="nonaktif" <?= (@$ptsp['status'] == 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
					</select>
				</div>
			</div>

			<div class="row mb-3">
				<div class="col-sm-8 text-end">
					<button type="submit" name="submit" class="btn btn-primary">Simpan</button>
					<a href="<?= base_url('admin/ptsp') ?>" class="btn btn-secondary">Batal</a>
				</div>
			</div>
		</form>
	</div>
</div>
