<form action="/google/upload" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file" />
    <button type="submit">Upload</button>
</form>


<h2>Google Drive Files</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Type</th>
        <th>Created</th>
        <th>Link</th>
    </tr>
    @foreach($files as $file)
    <tr>
        <td>{{ $file['name'] }}</td>
        <td>{{ $file['mimeType'] }}</td>
        <td>{{ $file['createdTime'] }}</td>
        <td><a href="{{ $file['webViewLink'] }}" target="_blank">Open</a></td>
    </tr>
    @endforeach
</table>
