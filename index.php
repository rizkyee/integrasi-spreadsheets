

<?php
	include 'header.php';
	include 'navbar.php';
?>


	<div class="container mt-3">
		<div class="row justify-content-center mb-5">
			<div class="col-md-6">
				<form method="post">
					<div class="mb-3">
						<label for="txtmapel" class="form-label">Mapel</label>
						<select class="form-control" id="txtmapel" name="txtmapel" aria-describedby="emailHelp">
							<option value="KIMIA">KIMIA</option>
							<option value="FISIKA">FISIKA</option>
							<option value="PAI">PAI</option>
							<option value="PPKN">PPKN</option>
							<option value="ASWAJA">ASWAJA</option>
							<option value="SENI BUDAYA">SENI BUDAYA</option>
							<option value="KEWIRAUSAHAAN">KEWIRAUSAHAAN</option>
							<option value="PENJASKES">PENJASKES</option>
							<option value="MATEMATIKA">MATEMATIKA</option>
							<option value="BAHASA JAWA">BAHASA JAWA</option>
							<option value="SEJARAH INDONESIA">SEJARAH INDONESIA</option>
							<option value="BAHASA INGGRIS">BAHASA INGGRIS</option>
							<option value="BAHASA INDONESIA">BAHASA INDONESIA</option>
							<option value="PBO">PBO</option>
							<option value="PEM. WEB">PEM. WEB</option>
							<option value="SIMKOMDIG">SIMKOMDIG</option>
							<option value="FOTOGRAFI">FOTOGRAFI</option>
							<option value="JAVASCRIPT">JAVASCRIPT</option>
							<option value="BASIS DATA">BASIS DATA</option>
							<option value="DESAIN GRAFIS">DESAIN GRAFIS</option>
							<option value="VIDEO EDITING">VIDEO EDITING</option>
							<option value="PEMODELAN P.L">PEMODELAN P.L</option>
							<option value="AUDIO EDITING">AUDIO EDITING</option>
							<option value="ANIMASI 2D N 3D">ANIMASI 2D N 3D</option>
							<option value="KOMPETENSI KEAHLIAN RPL">KOMPETENSI KEAHLIAN RPL</option>
							<option value="KOMPETENSI KEAHLIAN MM">KOMPETENSI KEAHLIAN MM</option>
							<option value="DASAR KOMPETENSI KEAHLIAN">DASAR KOMPETENSI KEAHLIAN</option>
						</select>
					</div>
					<div class="mb-3">
						<label for="txtlink" class="form-label">Link Sheets</label>
						<input type="text" class="form-control" id="txtlink" name="txtlink" value="https://docs.google.com/spreadsheets/d/e/2PACX-1vRjh0YWLfe8ZPrq3_m-lnr4vXpCVPgKKvyCmBDV2j0MmfFt1t0yCs6Gqfrl0dG2og/pub?output=csv">
					</div>
					<button type="submit" name="btn_lihat" class="btn btn-success">Lihat Data</button>
					<button type="submit" name="btn_singkron" class="btn btn-primary">Singkron Sekarang</button>
				</form>
			</div>
		</div>
		<table class="table table-bordered table-hover" style="width: 100%">
			<thead class="bg-dark text-white">
				<tr>
					<th style="width: 2%; text-align: center;">#</th>
					<th style="width: 10%; text-align: center;">Mapel</th>
					<th style="width: 15%; text-align: center;">Nama</th>
					<th style="width: 15%; text-align: center;">NIS</th>
					<th style="width: 5%; text-align: center;">Kelas</th>
					<th style="width: 10%; text-align: center;">Jurusan</th>
					<th style="width: 5%; text-align: center;">Token</th>
					<th style="width: 15%; text-align: center;">Waktu Mengerjakan</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td colspan="8">Data Kosong</td>
				</tr>
			</tbody>
		</table>
	</div>

<?php
	include 'footer.php';
	
?>
