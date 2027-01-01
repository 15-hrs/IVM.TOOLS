@extends('layouts.app')
@section('title', 'Members')
@section('content')
<div class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <p class="eyebrow">Accounts and permissions</p><h1>Members</h1>
        @if($users->isNotEmpty())
            <div class="table-wrap"><table><thead><tr><th>Member</th><th>Activations</th><th>Access</th><th>Role</th><th>Update</th></tr></thead><tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}<br><span class="muted">{{ $user->email }}</span></td>
                        <td>{{ $user->activations_count }}</td>
                        <td>{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                        <td colspan="2"><form class="table-actions" method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PATCH')
                            <select class="inline-input" name="role" aria-label="Role for {{ $user->name }}"><option value="user" @selected($user->role === 'user')>Member</option><option value="admin" @selected($user->role === 'admin')>Admin</option></select>
                            <select class="inline-input" name="is_active" aria-label="Access for {{ $user->name }}"><option value="1" @selected($user->is_active)>Active</option><option value="0" @selected(! $user->is_active)>Inactive</option></select>
                            <button class="button button-small" type="submit">Save</button>
                        </form></td>
                    </tr>
                @endforeach
            </tbody></table></div>
            {{ $users->links('components.pagination') }}
        @else
            <div class="empty-state">No members yet.</div>
        @endif
    </section>
</div>
@endsection
