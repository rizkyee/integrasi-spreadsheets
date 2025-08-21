const form = document.getElementById("form_siswa");
const isi_tabel = document.querySelector("tbody");

form.btn_lihat.setAttribute("data-bs-dismiss", "modal");

function get_id() {
    const jml_baris = isi_tabel.getElementsByTagName("tr").length;
    return jml_baris + 1;
}

function get_data() {
    const data_siswa = {
        id: get_id(),
        nis: form.txtnis.value,
        nama: form.txtnama.value,
        kelas: form.txtkelas.value,
    };
    return data_siswa;
}


function proses_data(e) {
    e.preventDefault();
    buat_table();
    console.log(get_data());
}

form.addEventListener("submit", proses_data);

function buat_table() {
    const tbody = document.querySelector("tbody");
    const tr_baru = document.createElement("tr");
    const td_id = document.createElement("td");
    const td_nis = document.createElement("td");
    const td_nama = document.createElement("td");
    const td_kelas = document.createElement("td");
    const td_tgl = document.createElement("td");
    const td_aksi = document.createElement("td");

    const texs_id = document.createTextNode(get_data().id);
    const texs_nis = document.createTextNode(get_data().nis);
    const texs_nama = document.createTextNode(get_data().nama);
    const texs_kelas = document.createTextNode(get_data().kelas);

    const d = new Date();
    const texs_tgl = document.createTextNode(d.getTime());

    const i_edit = document.createElement("i");
    const i_hapus = document.createElement("i");
    i_edit.className = "bx bx-edit";
    i_edit.setAttribute("style", "color: #fff; font-size: 1.5rem !important");

    i_hapus.className += "bx bx-trash";
    i_hapus.setAttribute("style", "color: #fff; font-size: 1.5rem !important");

    const btn_edit = document.createElement("button");
    const btn_hapus = document.createElement("button");

    btn_edit.setAttribute("data-bs-toggle", "modal");
    btn_edit.setAttribute("data-bs-target", "#modal_tambah");
    btn_edit.setAttribute("type", "button");
    btn_edit.className = "btn btn-warning btn-sm";

    btn_hapus.setAttribute("onclick", "click_hapus('1','siswa/siswa_hapus.html')");
    btn_hapus.setAttribute("type", "button");
    btn_hapus.className = "btn btn-warning btn-sm";

    btn_edit.appendChild(i_edit);
    btn_hapus.appendChild(i_hapus);

    td_id.appendChild(texs_id);
    td_nis.appendChild(texs_nis);
    td_nama.appendChild(texs_nama);
    td_kelas.appendChild(texs_kelas);
    td_tgl.appendChild(texs_tgl);
    td_aksi.appendChild(btn_edit);
    td_aksi.appendChild(btn_hapus);

    tr_baru.appendChild(td_id);
    tr_baru.appendChild(td_nis);
    tr_baru.appendChild(td_nama);
    tr_baru.appendChild(td_kelas);
    tr_baru.appendChild(td_tgl);
    tr_baru.appendChild(td_aksi);

    tbody.appendChild(tr_baru);

}
