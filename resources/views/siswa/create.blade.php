<form action="/siswa" method="POST">
    @csrf 

    <label>Nama</label><br>
    <input type="text" name="nama" placeholder="Nama"><br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas" placeholder="Kelas"><br><br>

    <label>Alamat</label><br>
    <input type="text" name="alamat" placeholder="Alamat"><br><br>

    <label>Nilai</label><br>
    <input type="text" name="nilai" placeholder="Nilai"><br><br>

    <label>Keterangan</label><br>
    <textarea name="keterangan"></textarea><br><br>
    
    <button type="submit">Simpan</button>
</form>
