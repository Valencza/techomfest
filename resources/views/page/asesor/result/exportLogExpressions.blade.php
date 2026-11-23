<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Ujian</th>
            <th>Session</th>
            <th>Attempt</th>
            <th>Expression</th>
            <th>Confidence</th>
            <th>Time</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->kelas }}</td>
                <td>{{ $item->ujian }}</td>
                <td>{{ $item->session }}</td>
                <td>{{ $item->attempt ?? '-' }}</td>
                <td>{{ $item->expression }}</td>
                <td @if ($item->confidence < 0.5) style="color: red;" @endif>
                    {{ $item->confidence }}
                </td>
                <td>{{ $item->time }}</td>
                <td>{{ $item->date }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
