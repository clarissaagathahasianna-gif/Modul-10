<!DOCTYPE html>
<html>
<head>
    <title>Daftar Fakultas - Telkom University</title>
    <!-- <style>
        table {
            border-collapse: collapse;
            width: 50%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style> -->
</head>
<body>
    <h2>Daftar Fakultas - Telkom University</h2>
    <table>
        <tr>
            <th>Kode</th>
            <th>Nama Fakultas</th>
        </tr>
        @foreach($fakultas as $f)
        <tr>
            <td>{{ $f['kode'] }}</td>
            <td>{{ $f['nama_fakultas'] }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
