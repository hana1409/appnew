<form action="/siswa/{{ $data->id }}" method="POST">
    @csrf 
    @method('PUT')
    <label>Nama</label><br>
    <input type="text" name="nama" value="{{ $data->nama }}"><br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas" value="{{ $data->kelas }}"><br><br>

    <label>Alamat</label><br>
    <input type="text" name="alamat" value="{{ $data->alamat }}"><br><br>

    <label>Nilai</label><br>
    <input type="text" name="nilai" value="{{ $data->nilai }}"><br><br>

    <label>Keterangan</label><br>
    <textarea name="keterangan">{{ $data->keterangan}}</textarea><br><br>
    <button type="submit">Simpan</button>
</form>