<div class="mb-3">
    <label class="form-label">Nama Karyawan <span class="text-danger">*</span></label>
    <input type="text" name="nama_karyawan" class="form-control" placeholder="Nama lengkap" required>
</div>
<div class="row g-2 mb-3">
    <div class="col-6">
        <label class="form-label">Username <span class="text-danger">*</span></label>
        <input type="text" name="username" class="form-control" placeholder="Username login" required>
    </div>
    <div class="col-6">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tdk diubah">
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Jabatan</label>
    <select name="jabatan" class="form-select">
        <option value="">-- Pilih Jabatan --</option>
        <option value="Kepala UPK">Kepala UPK</option>
        <option value="Bagian Keuangan">Bagian Keuangan</option>
        <option value="Bagian Pembukuan">Bagian Pembukuan</option>
        <option value="Bagian Verifikasi">Bagian Verifikasi</option>
        <option value="Bagian Pelayanan">Bagian Pelayanan</option>
        <option value="Bagian Penagihan">Bagian Penagihan</option>
        <option value="Juru Tagih">Juru Tagih</option>
    </select>
</div>
<div class="row g-2">
    <div class="col-6">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select">
            <option value="">-- Pilih --</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
    </div>
    <div class="col-6">
        <label class="form-label">No. Telepon</label>
        <input type="text" name="no_telepon" class="form-control" placeholder="08xxx">
    </div>
</div>
<div class="mb-3 mt-2">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap"></textarea>
</div>
