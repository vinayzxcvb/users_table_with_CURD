<!DOCTYPE html>
<html>

<head>
    <style>
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #dddddd;
        }
    </style>
</head>

<body> 
<a href="{{ route('create') }}">create a User</a>

@if (session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif
    <h2>Users Table</h2>

    <table>
        <tr>
            <th>id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th>Actions</th>
        </tr>
        @if (isset($users) && $users->count($users) > 0)
        @foreach ($users as $user)
        <tr>
            <th>{{ $user->id }}</th>            
            <th>{{ $user->name }}</th>
            <th>{{ $user->email }}</th>
            <th>{{ $user->created_at }}</th>
            <th>{{ $user->updated_at }}</th>
            <th style="display: flex; gap: 10px;">
                <a href="{{ route('users.show', $user->id) }}">View</a>
                <a href="{{ route('users.edit', $user->id) }}">Edit</a>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?');">Delete</button>
                </form>
            </th>
        </tr>
        @endforeach
        <tr>
            <td colspan="6" class="text-center" style="padding: 10px; display: flex; justify-content: center; align-items: center; ">
                {{ $users->links() }} <!-- Pagination links -->
                <!-- {{ $users->count() }} -->
                <!-- Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} -->
            </td>
        </tr>
        @else
        <tr>
            <td colspan="6" class="text-center">No users found.</td>
        </tr>
        @endif
        
    </table>

</body>

</html>