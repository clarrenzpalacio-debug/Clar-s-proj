@php $cardColors=['linear-gradient(135deg,#7c3aed,#a855f7)','linear-gradient(135deg,#d97706,#f59e0b)','linear-gradient(135deg,#0ea5e9,#38bdf8)']; $cardEmoji=['🔧','🎵','🏃']; @endphp
@forelse($events->take(3) as $event)
@php $cnt=$event->users()->count(); $max=$event->max_attendees; $pct=$max?min(100,round(($cnt/$max)*100)):0; $fc=$pct>=100?'full':($pct>=75?'warn':''); @endphp
<a href="{{ route('events.show', $event) }}" class="ecard">
    <div class="ecard-top">
        <div class="ecard-icon" style="background:{{ $cardColors[$loop->index%3] }}">{{ $cardEmoji[$loop->index%3] }}</div>
        <span class="ecard-badge">{{ strtoupper(substr($event->title,0,2)) }}</span>
    </div>
    <div class="ecard-title">{{ $event->title }}</div>
    <div class="ecard-date">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</div>
    <div class="ecard-meta">
        <div class="ecard-meta-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>{{ \Carbon\Carbon::parse($event->event_date)->format('g:i A') }}</div>
        <div class="ecard-meta-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>{{ $event->location }}</div>
    </div>
    <div class="ecard-footer">
        <div class="ecard-attendees"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2"/></svg><strong>{{ $cnt }}</strong>/{{ $max??'∞' }}</div>
        @if($max)<div class="ecard-prog"><div class="ecard-prog-fill {{ $fc }}" style="width:{{ $pct }}%"></div></div>@endif
    </div>
</a>
@empty
<div style="grid-column: 1 / -1; color: #555; font-size: 13px; text-align: center; padding: 40px 20px;">
    No events found matching "{{ request('search') }}". <a href="{{ route('dashboard') }}" style="color:#4ade80;">Clear search</a>
</div>
@endforelse