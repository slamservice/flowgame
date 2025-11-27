<div class="min-h-screen p-2" x-data="{ command: @entangle('command') }">
    {{-- Help Modal --}}
    @if($showHelp)
    <div class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4" wire:click="toggleHelp">
        <div class="bg-gray-800 rounded-lg p-4 max-w-md w-full max-h-[90vh] overflow-y-auto" @click.stop>
            <h2 class="font-bold text-xl mb-4 text-center">Guida Comandi</h2>

            <div class="space-y-4 text-sm">
                <div>
                    <h3 class="font-bold text-blue-400 mb-2">TIRI</h3>
                    <div class="space-y-1 text-gray-300">
                        <div><code class="bg-gray-700 px-1 rounded">12+2</code> #12 canestro da 2</div>
                        <div><code class="bg-gray-700 px-1 rounded">12-2</code> #12 tiro da 2 sbagliato</div>
                        <div><code class="bg-gray-700 px-1 rounded">12+3</code> #12 tripla segnata</div>
                        <div><code class="bg-gray-700 px-1 rounded">12-3</code> #12 tripla sbagliata</div>
                        <div><code class="bg-gray-700 px-1 rounded">12+1</code> #12 tiro libero segnato</div>
                        <div><code class="bg-gray-700 px-1 rounded">12-1</code> #12 tiro libero sbagliato</div>
                        <div><code class="bg-gray-700 px-1 rounded">12+2.7</code> #12 canestro da 2, zona 7</div>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-green-400 mb-2">ALTRE STATISTICHE</h3>
                    <div class="space-y-1 text-gray-300">
                        <div><code class="bg-gray-700 px-1 rounded">12o</code> #12 rimbalzo offensivo</div>
                        <div><code class="bg-gray-700 px-1 rounded">12d</code> #12 rimbalzo difensivo</div>
                        <div><code class="bg-gray-700 px-1 rounded">12f</code> #12 fallo commesso</div>
                        <div><code class="bg-gray-700 px-1 rounded">v2</code> Avversari +2 punti</div>
                        <div><code class="bg-gray-700 px-1 rounded">v3</code> Avversari +3 punti</div>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-yellow-400 mb-2">CAMBI</h3>
                    <div class="space-y-1 text-gray-300">
                        <div><code class="bg-gray-700 px-1 rounded">+5-12</code> Entra #5, esce #12</div>
                        <div><code class="bg-gray-700 px-1 rounded">+5-12.345</code> Cambio a 3:45</div>
                        <div><code class="bg-gray-700 px-1 rounded">+5,7-12,10</code> Cambio multiplo</div>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-purple-400 mb-2">QUARTI</h3>
                    <div class="space-y-1 text-gray-300">
                        <div><code class="bg-gray-700 px-1 rounded">+q1</code> Inizio Q1</div>
                        <div><code class="bg-gray-700 px-1 rounded">-q1</code> Fine Q1</div>
                        <div><code class="bg-gray-700 px-1 rounded">+q1.2130</code> Inizio Q1 alle 21:30</div>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-orange-400 mb-2">QUINTETTO</h3>
                    <div class="space-y-1 text-gray-300">
                        <div><code class="bg-gray-700 px-1 rounded">+7,12,15,14,16</code> Imposta quintetto</div>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-red-400 mb-2">ALTRO</h3>
                    <div class="space-y-1 text-gray-300">
                        <div><code class="bg-gray-700 px-1 rounded">u</code> Annulla ultimo comando</div>
                    </div>
                </div>
            </div>

            <button wire:click="toggleHelp" class="w-full mt-4 py-2 bg-blue-600 rounded font-bold">Chiudi</button>
        </div>
    </div>
    @endif

    {{-- Settings Modal --}}
    @if($showSettings)
    <div class="fixed inset-0 bg-black/70 flex items-center justify-center z-50" wire:click="toggleSettings">
        <div class="bg-gray-800 rounded-lg p-4 m-4 max-w-sm w-full" @click.stop>
            <h2 class="font-bold text-lg mb-4">Impostazioni</h2>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Data</label>
                    <input type="date" value="{{ $game->game_date?->format('Y-m-d') }}" id="settings-date" class="w-full bg-gray-700 rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Ora Inizio</label>
                    <input type="time" value="{{ $game->start_time }}" id="settings-start" class="w-full bg-gray-700 rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Ora Fine</label>
                    <input type="time" value="{{ $game->end_time }}" id="settings-end" class="w-full bg-gray-700 rounded px-3 py-2">
                </div>
            </div>
            <button wire:click="toggleSettings" class="w-full mt-4 py-2 bg-blue-600 rounded font-bold">Chiudi</button>
            <button wire:click="toggleEndGame" class="w-full mt-2 py-2 bg-red-600 rounded font-bold">Termina Partita</button>
        </div>
    </div>
    @endif

    {{-- End Game Modal --}}
    @if($showEndGame)
    <div class="fixed inset-0 bg-black/70 flex items-center justify-center z-50">
        <div class="bg-gray-800 rounded-lg p-4 m-4 max-w-sm w-full">
            <h2 class="font-bold text-lg mb-4">Termina Partita</h2>
            <div class="text-center text-2xl font-bold mb-4">{{ $game->score_us }} - {{ $game->score_them }}</div>
            @if($game->referee_id)
            <div class="mb-4">
                <label class="block text-sm text-gray-400 mb-2">Voto Arbitro: {{ $game->referee_display_name }}</label>
                <div class="flex justify-center gap-2">
                    @for($i = 1; $i <= 5; $i++)
                    <button wire:click="$set('refereeRating', {{ $i }})"
                        class="w-10 h-10 rounded {{ $refereeRating === $i ? 'bg-yellow-500' : 'bg-gray-700' }}">{{ $i }}</button>
                    @endfor
                </div>
            </div>
            @endif
            <div class="flex gap-2">
                <button wire:click="endGame" class="flex-1 py-2 bg-green-600 rounded font-bold">Salva</button>
                <button wire:click="toggleEndGame" class="flex-1 py-2 bg-gray-600 rounded">Annulla</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Header with scores --}}
    <div class="flex justify-between items-center mb-1 px-1">
        <div class="text-left">
            <div class="text-xs text-gray-400">{{ $game->team->name }}</div>
            <div class="text-3xl font-bold text-green-400">{{ $game->score_us }}</div>
        </div>
        <div class="text-center">
            <button wire:click="toggleSettings" class="text-xs text-gray-500">
                {{ $game->formatted_date }} {{ $game->start_time }}
            </button>
            <div class="text-sm px-3 py-1 rounded {{ $game->quarter_active ? 'bg-green-600' : 'bg-gray-700' }}">
                {{ $game->current_quarter === 0 ? '—' : "Q{$game->current_quarter}" }}
            </div>
            @if($game->current_quarter > 0)
            <div class="text-xs text-gray-500">{{ $attackDirection === 'front' ? 'ATT->' : '<-ATT' }}</div>
            @endif
            <div class="text-xs mt-1 px-2 py-0.5 rounded"
                 style="background-color: {{ strtolower($game->jersey_color) === 'bianco' ? '#fff' : strtolower($game->jersey_color) }};
                        color: {{ in_array(strtolower($game->jersey_color), ['bianco', 'giallo']) ? '#000' : '#fff' }};">
                {{ $game->jersey_color }}
            </div>
        </div>
        <div class="text-right">
            <div class="text-xs text-gray-400">{{ $game->opponent_display_name }}</div>
            <div class="text-3xl font-bold text-red-400">{{ $game->score_them }}</div>
        </div>
    </div>

    {{-- Command Input --}}
    <div class="flex gap-1 mb-1">
        <input type="text"
               wire:model="command"
               wire:keydown.enter="executeCommand"
               class="flex-1 bg-gray-800 text-xl text-center py-2 rounded-lg border-2 border-gray-700 focus:border-blue-500 focus:outline-none font-mono"
               placeholder="+q1  12+2  +5-7.345"
               autocomplete="off"
               autocapitalize="off"
               autofocus>
        <button wire:click="toggleHelp" class="bg-blue-600 px-3 rounded-lg font-bold">?</button>
    </div>

    {{-- Feedback --}}
    <div class="text-center text-base mb-1 h-6 font-semibold
        {{ $feedbackType === 'error' ? 'text-red-400' : ($feedbackType === 'warning' ? 'text-yellow-400' : 'text-green-400') }}">
        {{ $feedback }}
    </div>

    {{-- Players on Court --}}
    <div class="mb-2">
        <div class="text-xs text-gray-500 uppercase mb-1">In Campo</div>
        <div class="grid grid-cols-5 gap-1">
            @foreach($playersOnCourt as $gp)
            @php
                $pts = $gp->points;
                $foulOut = $gp->fouls >= 5;
            @endphp
            <div class="border rounded p-1 text-center {{ $foulOut ? 'bg-red-900/50 border-red-500' : 'bg-green-900/50 border-green-700' }}">
                <div class="text-lg font-bold">{{ $gp->jersey_number }}</div>
                <div class="text-xs text-gray-400 truncate">{{ $gp->short_name }}</div>
                <div class="text-sm font-semibold text-green-300">{{ $pts }}p</div>
                <div class="text-xs {{ $gp->fouls >= 4 ? 'text-red-400 font-bold' : 'text-gray-500' }}">
                    {{ $gp->fouls }}f {{ $gp->total_rebounds }}r
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Players on Bench --}}
    <div class="mb-2">
        <div class="text-xs text-gray-500 uppercase mb-1">Panchina</div>
        <div class="flex flex-wrap gap-1">
            @foreach($playersOnBench as $gp)
            @php
                $pts = $gp->points;
                $foulOut = $gp->fouls >= 5;
            @endphp
            <div class="border rounded px-2 py-1 text-center min-w-[44px] {{ $foulOut ? 'bg-red-900/30 border-red-700' : 'bg-gray-800 border-gray-700' }}">
                <div class="text-base font-bold">{{ $gp->jersey_number }}</div>
                <div class="text-xs {{ $gp->fouls >= 4 ? 'text-red-400' : 'text-gray-500' }}">{{ $pts }}p {{ $gp->fouls }}f</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Back to Admin --}}
    <div class="fixed bottom-4 left-4">
        <a href="{{ route('filament.admin.resources.games.index') }}"
           class="bg-gray-700 px-3 py-2 rounded text-sm">
            Torna alle Partite
        </a>
    </div>
</div>
