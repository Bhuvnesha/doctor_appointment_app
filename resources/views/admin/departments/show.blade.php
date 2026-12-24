<h5>Department Details</h5>
<table>
    <tr>
        <td>Name</td>
        <td>{{ $row->name }}</td>
    </tr>
    <tr>
        <td>Slug</td>
        <td>{{ $row->slug }}</td>
    </tr>
    <tr>
        <td>Description</td>
        <td>{{ $row->description }}</td>
    </tr>
    <tr>
        <td>Active</td>
        <td>{{ $row->is_active ? 'Yes' : 'No' }}</td>
    </tr>
</table>
<a href="{{ route('departments.edit', $row->id) }}">Edit</a>
<a href="{{ route('departments.index') }}">Back to list</a>
