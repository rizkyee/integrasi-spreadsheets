<?php
include '../header.php';
include '../navbar.php';
?>

<div class="container mt-3">
	<div class="row mb-2">
		<div class="col-md-6">
			<a href="mapel_tambah.php" class="btn btn-primary">Tambah Data</a>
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
				<th style="width: 10%; text-align: center;">Nama Mapel</th>
				<th style="width: 15%; text-align: center;">Jenis Mapel</th>
				<th style="width: 15%; text-align: center;">Tgl Buat</th>
				<th style="width: 15%; text-align: center;">Aksi</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>1</td>
				<td>BAHASA INGGRIS <br> 20203</td>
				<td>Umum</td>
				<td>2022-03-04 00:00:00</td>
				<td>
					<button onclick="window.location='../mapel/mapel_edit.php'" type="button" class="btn btn-warning btn-sm">
						<i class='bx bx-edit' style="color: #fff;font-size: 1.5rem !important;"></i>
					</button>
					<button onclick="click_hapus('1','../mapel/mapel_hapus.php')" type="button" class="btn btn-danger btn-sm">
						<i class='bx bx-trash' style="color: #fff;font-size: 1.5rem !important;"></i>
					</button>
				</td>
			</tr>
		</tbody>
	</table>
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

<?php
include '../footer.php';
?>