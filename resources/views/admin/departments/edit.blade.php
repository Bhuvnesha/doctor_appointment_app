@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<h5>Edit Department</h5>
<form action="{{ route('departments.update', $row->id) }}" method="post">
@method('PUT')
@csrf
<table>
    <tr>
        <td>Name</td>
        <td><input type="text" name="name" value="{{ old('name', $row->name) }}" required></td>
    </tr>
    <tr>
        <td>Slug</td>
        <td><input type="text" name="slug" value="{{ old('slug', $row->slug) }}" required>
            <small>Lowercase letters, numbers and hyphens, e.g. cardiology</small></td>
    </tr>
    <tr>
        <td>Description</td>
        <td><textarea name="description" id="description">{{ old('description', $row->description) }}</textarea></td>
    </tr>
    <tr>
        <td></td>
        <td><button type="submit">Update</button></td>
    </tr>
</table>
</form>
