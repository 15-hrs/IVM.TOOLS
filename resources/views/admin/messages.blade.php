@extends('layouts.app')
@section('title', 'Contact messages')
@section('content')
<div class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <p class="eyebrow">Inbox</p><h1>Contact messages</h1>
        @if($messages->isNotEmpty())
            <div class="table-wrap"><table><thead><tr><th>From</th><th>Message</th><th>Status</th><th>Update</th></tr></thead><tbody>
                @foreach($messages as $message)
                    <tr>
                        <td>{{ $message->name }}<br><a class="muted" href="mailto:{{ $message->email }}">{{ $message->email }}</a><br><span class="muted">{{ $message->created_at->format('M j, Y') }}</span></td>
                        <td><strong>{{ $message->subject }}</strong><details><summary>Read message</summary><p>{{ $message->message }}</p></details></td>
                        <td>{{ ucfirst($message->status) }}</td>
                        <td><form class="table-actions" method="POST" action="{{ route('admin.messages.update', $message) }}">@csrf @method('PATCH')
                            <select class="inline-input" name="status" aria-label="Message status"><option value="unread" @selected($message->status === 'unread')>Unread</option><option value="read" @selected($message->status === 'read')>Read</option><option value="archived" @selected($message->status === 'archived')>Archived</option></select><button class="button button-small" type="submit">Save</button>
                        </form></td>
                    </tr>
                @endforeach
            </tbody></table></div>
            {{ $messages->links('components.pagination') }}
        @else
            <div class="empty-state">Your inbox is empty.</div>
        @endif
    </section>
</div>
@endsection
