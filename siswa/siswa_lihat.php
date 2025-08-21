<?php
include '../header.php';
include '../navbar.php';
?>

<div class="container mt-3">
	<div class="row mb-2">
		<div class="col-md-6">
			<button data-bs-toggle="modal" data-bs-target="#modal_tambah" class="btn btn-primary">Tambah Data</button>
		</div>
		<div class="col-md-2"></div>
		<div class="col-md-4">
			<button type="button" class="btn_ btn_circle btn_primary" style="float: right;">
				<i class='bx bx-refresh' style="color: #fff;font-size: 1.5rem !important;"></i>
			</button>
		</div>
	</div>
	<table class="table table-bordered table-hover" style="width: 100%">
		<thead class="bg-dark text-white">
			<tr>
				<th style="width: 2%; text-align: center;">#</th>
				<th style="width: 10%; text-align: center;">NIS</th>
				<th style="width: 10%; text-align: center;">Nama Siswa</th>
				<th style="width: 15%; text-align: center;">Kelas</th>
				<th style="width: 15%; text-align: center;">Tgl Buat</th>
				<th style="width: 15%; text-align: center;">Aksi</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>1</td>
				<td>2022.5436.5466</td>
				<td>BAHASA INGGRIS <br> 20203</td>
				<td>XII</td>
				<td>2022-03-04 00:00:00</td>
				<td>
					<button data-bs-toggle="modal" data-bs-target="#modal_tambah" type="button" class="btn btn-warning btn-sm">
						<i class='bx bx-edit' style="color: #fff;font-size: 1.5rem !important;"></i>
					</button>
					<button onclick="click_hapus('1','siswa/siswa_hapus.html')" type="button" class="btn btn-danger btn-sm">
						<i class='bx bx-trash' style="color: #fff;font-size: 1.5rem !important;"></i>
					</button>
				</td>
			</tr>
		</tbody>
	</table>
</div>
<!-- Modal -->
<div class="modal fade" id="modal_tambah" tabindex="-1" aria-labelledby="modal_tambahLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_tambahLabel">Modal title</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="form_siswa" method="post">
					<div class="mb-3">
						<label for="txtmapel" class="form-label">ID</label>
						<input type="text" class="form-control" id="txtid" name="txtid" disabled placeholder="ID diisi oleh sistem">
					</div>
					<div class="mb-3">
						<label for="txtnis" class="form-label">NIS</label>
						<input type="text" class="form-control" id="txtnis" name="txtnis" value="">
						<div id="txtnis_label" class="form-text">Pastikan NIS tidak sama</div>
					</div>
					<div class="mb-3">
						<label for="txtnama" class="form-label">Nama Siswa</label>
						<input type="text" class="form-control" id="txtnama" name="txtnama" value="">
					</div>
					<div class="mb-3">
						<label for="txtlink" class="form-label">Kelas</label>
						<div class="row">
							<div class="col-md-12">
								<div class="form-check form-check-inline">
									<input checked class="form-check-input" type="radio" name="txtkelas" id="txtx" value="X">
									<label class="form-check-label" for="txtx">X</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="txtkelas" id="txtxi" value="XI">
									<label class="form-check-label" for="txtxi">XI</label>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" name="btn_lihat" class="btn btn-success">Simpan</button>
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script>
	function click_hapus(id, base_url) {
		Swal.fire({
			title: 'Anda yakin hapus data?',
			text: "Data akan dihapus dari database.",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Ya, Hapus'
		}).then((result) => {
			if (result.isConfirmed) {
				Swal.fire(
					'Deleted!',
					'Your file has been deleted.',
					'success'
				)
			}
		})
	}
</script>

<script src="script_siswa.js"></script>

<?php
include '../footer.php';

?>