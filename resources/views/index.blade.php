<h1>Daftar Buyer</h1>
<table border="1">
    <tr>
        <th>Username</th>
        <th>Email</th>
    </tr>
    @foreach($buyers as $b)
    <tr>
        <td>{{ $b->Username }}</td>
        <td>{{ $b->Email }}</td>
    </tr>
    @endforeach
</table>

