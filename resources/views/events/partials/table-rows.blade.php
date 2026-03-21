@forelse($events as $event)
@php
    $joined = $event->users()->count();
    $max = $event->max_attendees;
    $pct = $max ? min(100, round(($joined / $max) * 100)) : 0;
    $fillClass = $pct >= 100 ? 'full' : ($pct >= 75 ? 'warn' : '');
    $isFull = $max && $joined >= $max;
    $hasJoined = $event->users()->where('user_id', auth()->id())->exists();
@endphp
<tr id="event-row-{{ $event->id }}">
    <td style="color:#555;">{{ $loop->iteration }}</td>
    <td>
        <div class="event-title">{{ $event->title }}</div>
        @if($hasJoined)<span class="joined-badge" id="joined-badge-{{ $event->id }}">✓ Joined</span>@endif
    </td>
    <td>
        <span class="badge-green">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</span>
        <div style="color:#666;font-size:11px;margin-top:3px;">{{ \Carbon\Carbon::parse($event->event_date)->format('g:i A') }}</div>
    </td>
    <td>{{ $event->location }}</td>
    <td>
        @if($max)
        <div class="attendee-wrap">
            <div class="attendee-label">
                <span id="count-{{ $event->id }}">{{ $joined }} joined</span>
                <span>{{ $max }} max</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill {{ $fillClass }}" id="progress-{{ $event->id }}" style="width:{{ $pct }}%"></div>
            </div>
        </div>
        @else
        <span style="color:#fff;font-weight:600;" id="count-{{ $event->id }}">{{ $joined }}</span>
        <span style="color:#555;font-size:11px;"> / unlimited</span>
        @endif
    </td>
    <td>
        <div class="actions" id="actions-{{ $event->id }}">
            <a href="{{ route('events.show', $event) }}" class="btn-sm btn-view">👁 View</a>

            {{-- Join/Leave button --}}
            @if($hasJoined)
            <button class="btn-sm btn-leave ajax-leave" data-id="{{ $event->id }}" data-url="{{ route('events.leave', $event) }}">↩ Leave</button>
            @elseif($isFull)
            <span class="btn-sm btn-full">🔒 Full</span>
            @else
            <button class="btn-sm btn-join ajax-join" data-id="{{ $event->id }}" data-url="{{ route('events.join', $event) }}">+ Join</button>
            @endif

            <a href="{{ route('events.edit', $event) }}" class="btn-sm btn-edit">✏️ Edit</a>
            <button class="btn-sm btn-delete ajax-delete" data-id="{{ $event->id }}" data-url="{{ route('events.destroy', $event) }}" data-title="{{ $event->title }}">🗑</button>
        </div>
    </td>
</tr>
@empty
<tr id="empty-row">
    <td colspan="6">
        <div class="empty">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/></svg>
            <p>No events found.</p>
            <a href="{{ route('events.create') }}" class="btn-create">+ Create your first event</a>
        </div>
    </td>
</tr>
@endforelse