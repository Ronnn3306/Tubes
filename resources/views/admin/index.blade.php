@foreach($users as $user)
<tr>
  <td>{{ $user->name }}</td>
  <td>{{ $user->email }}</td>
  <td>
    <a href="/admin/users/{{ $user->id }}/edit">Edit</a>
    <form method="POST" action="/admin/users/{{ $user->id }}">
        @csrf
        @method('DELETE')
        <button>Hapus</button>
    </form>
  </td>
</tr>
@endforeach
