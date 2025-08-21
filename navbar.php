
<?php
 $base_url = "http://localhost/php/Integrasi_Spreadsheets/"
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
		<div class="container">
			<a class="navbar-brand" href="#">Navbar</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNavDropdown">
				<ul class="navbar-nav">
					<li class="nav-item">
						<a class="nav-link" aria-current="page" href="<?=$base_url?>index.php">Singkron</a>
					</li>
					<li class="nav-item" id="html_rekap">
						<a class="nav-link" href="<?=$base_url?>rekap.php">Rekap</a>
					</li>
					<li class="nav-item dropdown" id="html_master">
						<a class="nav-link dropdown-toggle" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">Master</a>
						<ul class="dropdown-menu" aria-labelledby="navbarDropdown">
							<li id="html_siswa"><a class="dropdown-item" href="<?=$base_url?>siswa/siswa_lihat.php">Siswa</a></li>
							<li id="html_mapel"><a class="dropdown-item" href="<?=$base_url?>mapel/mapel_lihat.php">Mapel</a></li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</nav>