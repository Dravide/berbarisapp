<div>
    @php
        $count = count($sections);
        $skipNext = false;
    @endphp
    @for($i = 0; $i < $count; $i++)
        @if($skipNext)
            @php $skipNext = false; @endphp
            @continue
        @endif

        @php
            $section = $sections[$i];
            $next = $sections[$i + 1] ?? null;
            $isTvPair = in_array($section['type'], ['ticket', 'vote'], true)
                && $next
                && in_array($next['type'], ['ticket', 'vote'], true)
                && $next['type'] !== $section['type'];
        @endphp

        @if($isTvPair && ($ticketEvents->isNotEmpty() || $voteEvents->isNotEmpty()))
            @php
                $skipNext = true;
                $bothActive = $ticketEvents->isNotEmpty() && $voteEvents->isNotEmpty();
            @endphp
            <div class="section-pad bg-surface-container-low">
                <div class="container-landing">
                    <div class="grid grid-cols-1 gap-10 {{ $bothActive ? 'lg:grid-cols-2 lg:gap-12' : 'max-w-3xl' }}">
                        @foreach([$section, $next] as $tvSec)
                            @if($tvSec['type'] === 'ticket')
                                @include('components.landing.ticket', ['section' => (object)['content' => $tvSec['content']], 'events' => $ticketEvents, 'inPair' => true])
                            @else
                                @include('components.landing.vote', ['section' => (object)['content' => $tvSec['content']], 'events' => $voteEvents, 'inPair' => true])
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            @switch($section['type'])
                @case('hero')
                    @include('components.landing.hero', [
                        'section' => (object)['content' => $section['content']],
                        'upcomingEvent' => $upcomingEvent ?? null,
                        'hasEvents' => $eventners->isNotEmpty(),
                    ])
                    @break
                @case('features')
                    @include('components.landing.features', ['section' => (object)['content' => $section['content']]])
                    @break
                @case('pricing')
                    @include('components.landing.pricing', ['section' => (object)['content' => $section['content']]])
                    @break
                @case('perbandingan')
                    @include('components.landing.perbandingan', ['section' => (object)['content' => $section['content']]])
                    @break
                @case('eventners')
                    @include('components.landing.eventners', ['eventners' => $eventners, 'featuredEvent' => $featuredEvent ?? null])
                    @break
                @case('ticket')
                    @include('components.landing.ticket', ['section' => (object)['content' => $section['content']], 'events' => $ticketEvents, 'inPair' => false])
                    @break
                @case('vote')
                    @include('components.landing.vote', ['section' => (object)['content' => $section['content']], 'events' => $voteEvents, 'inPair' => false])
                    @break
                @case('cta')
                    @include('components.landing.cta', ['section' => (object)['content' => $section['content']]])
                    @break
                @case('faq')
                    @include('components.landing.faq', ['section' => (object)['content' => $section['content']]])
                    @break
                @case('team')
                    @include('components.landing.team', ['section' => (object)['content' => $section['content']]])
                    @break
                @case('sponsor')
                    @include('components.landing.sponsor')
                    @break
            @endswitch
        @endif
    @endfor
</div>
