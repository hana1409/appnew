<h1>Data Siswa</h1>

<a href="/siswa/create">+ Tambah Data</a><br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Alamat</th>
        <th>Nilai</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>

    @php $no = 1; @endphp

    @foreach($data as $d)
    <tr>
        <td>{{ $no++ }}</td>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->kelas }}</td>
        <td>{{ $d->alamat }}</td>
        <td>{{ $d->nilai }}</td>
        <td>{{ $d->keterangan }}</td>
        <td>
            <a href="/siswa/{{ $d->id }}/edit">Edit</a>

            <form action="/siswa/{{ $d->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>