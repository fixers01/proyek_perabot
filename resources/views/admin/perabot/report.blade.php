<!doctype html><html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:11px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #333;padding:6px}th{background:#eee}</style></head><body>
<h2 style="text-align:center">Laporan Data Perabot Rumah Tangga</h2><table><thead><tr><th>ID Perabot</th><th>Nama Perabot</th><th>Bahan</th><th>Ukuran</th><th>Harga</th></tr></thead><tbody>
@foreach($perabot as $item)<tr><td>{{ $item->id }}</td><td>{{ $item->nama_perabot }}</td><td>{{ $item->bahan }}</td><td>{{ $item->ukuran }}</td><td>Rp {{ number_format($item->harga,0,',','.') }}</td></tr>@endforeach
</tbody></table></body></html>
