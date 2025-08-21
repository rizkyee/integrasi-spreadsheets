<?php
include '../header.php';
include '../navbar.php';
?>
<div class="container mt-3">
	<div class="row justify-content-center mb-5">
		<div class="col-md-6">
			<form method="post">
				<div class="mb-3">
					<label for="txtmapel" class="form-label">ID</label>
					<input type="text" class="form-control" id="txtid" name="txtid" disabled placeholder="ID diisi oleh sistem" value="025456">
				</div>
				<div class="mb-3">
					<label for="txtmapel" class="form-label">Mapel</label>
					<input type="text" class="form-control" id="txtlink" name="txtlink" value="BAHASA INGGRIS">
					<div id="txtmapel_label" class="form-text">Pastikan Nama tidak sama</div>
				</div>
				<div class="mb-3">
					<label for="txtlink" class="form-label">Jenis</label>
					<div class="row">
						<div class="col-md-12">
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="radio" name="txtjenis" id="txtumum" value="umum">
								<label class="form-check-label" for="txtumum">Umum</label>
							</div>
							<div class="form-check form-check-inline">
								<input checked class="form-check-input" type="radio" name="txtjenis" id="txtproduktif" value="produktif">
								<label class="form-check-label" for="txtproduktif">Produktif</label>
							</div>
						</div>
					</div>
				</div>
				<button type="submit" name="btn_lihat" class="btn btn-success">Simpan</button>
				<button type="reset" name="btn_batal" class="btn btn-info">Batal</button>
			</form>
		</div>
	</div>
</div>


<?php
include '../footer.php';
?>