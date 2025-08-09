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



  <h2>User Details</h2>
  @if (isset($user))
  <table>
    <tr>
      <th>ID</th>
      <td>{{ $user->id }}</td>
    </tr>
    <tr>
      <th>Name</th>
      <td>{{ $user->name }}</td>
    </tr>
    <tr>
      <th>Email</th>
      <td>{{ $user->email }}</td>
    </tr>
    <tr>
      <th>Created At</th>
      <td>{{ $user->created_at }}</td>
    </tr>
    <tr>
      <th>Updated At</th>
      <td>{{ $user->updated_at }}</td>
    </tr>
    <tr>
      <th>gender</th>
      <td>{{ $user->profiles->gender ?? 'N/A' }}</td>
    </tr>
    <tr>
      <th>dob</th>
      <td>{{ $user->profiles->dob ?? 'N/A' }}</td>
    </tr>
    <tr>
      <th>bio</th>
      <td>{{ $user->profiles->bio ?? 'N/A' }}</td>
    </tr>
    <tr>
      <th>address</th>
      <td>{{ $user->profiles->address ?? 'N/A' }}</td>
    </tr>
  </table>
  <a href="{{ route('users.index') }}">Back to User List</a>
  @else
  <p>User not found.</p>
  @endif
</body>

</html>