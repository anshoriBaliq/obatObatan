<!DOCTYPE html>
<html>
<head>
    <title>Detail Obat - {{ $medicine->nama_obat }}</title>
</head>
<body>
    <h1>Detail Obat</h1>

    <table border="1">
        <tr>
            <th>Kode Obat</th>
            <td>{{ $medicine->kode_obat }}</td>
        </tr>
        <tr>
            <th>Nama Obat</th>
            <td>{{ $medicine->nama_obat }}</td>
        </tr>
        <tr>
            <th>Jenis</th>
            <td>{{ $medicine->jenis }}</td>
        </tr>
        <tr>
            <th>Satuan</th>
            <td>{{ $medicine->satuan }}</td>
        </tr>
        <tr>
            <th>Stok</th>
            <td>{{ $medicine->stok }}</td>
        </tr>
        <tr>
            <th>Harga Beli</th>
            <td>Rp {{ number_format($medicine->harga_beli, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Harga Jual</th>
            <td>Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Supplier</th>
            <td>{{ $medicine->supplier->nama_supplier }}</td>
        </tr>
        <tr>
            <th>Alamat Supplier</th>
            <td>{{ $medicine->supplier->alamat }}, {{ $medicine->supplier->kota }}</td>
        </tr>
        <tr>
            <th>No. Telp Supplier</th>
            <td>{{ $medicine->supplier->no_telp }}</td>
        </tr>
        <tr>
            <th>Tanggal Ditambahkan</th>
            <td>{{ $medicine->created_at->format('d-m-Y H:i') }}</td>
        </tr>
    </table>

    <br>
    <a href="{{ route('catalog.index') }}">Kembali ke Katalog</a>
</body>
</html>