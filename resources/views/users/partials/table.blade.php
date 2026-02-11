@forelse($users as $user)
<tr>
    <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>
        @if($user->is_admin)
            <span class="badge bg-danger">Admin</span>
        @else
            <span class="badge bg-secondary">User</span>
        @endif
    </td>
    <td>{{ $user->created_at->format('d/m/Y') }}</td>
    <td>
        @if($user->id !== auth()->id())
        <button class="btn btn-sm btn-warning btn-edit" data-id="{{ $user->id }}">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-sm btn-danger btn-delete" data-id="{{ $user->id }}" data-name="{{ $user->name }}">
            <i class="fas fa-trash"></i>
        </button>
        @else
        <span class="badge bg-info">Akun Sendiri</span>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center py-4">
        <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
        <h5>Belum ada user</h5>
    </td>
</tr>
@endforelse