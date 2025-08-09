<!DOCTYPE html>
<html>
<body>
    <a href="{{ route('users.index') }}">Back to Users List</a>
    <p>@if (session('errors'))</p>
      @if (session('errors')->any())
        <p style="color: blue;">Please correct the errors below:</p>
        <ul style="color: red;">
            @foreach (session('errors')->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
 
    @endif
    @endif

    <h2>Edit User</h2>
<form action="{{ route('users.update', $user->id) }}" method="post">
    @csrf
    @method('PUT')
  <label for="name">name:</label><br>
  <input type="text" id="name" name="name" value="{{ $user->name }}"><br>
    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" value="{{ $user->email }}"><br><br>
    <label for="password">Password:</label><br>
    <input type="password" id="password" name="password" value="{{ old('password') }}"><br><br>
  <input type="submit" value="Submit">
</form> 
</body>
</html>