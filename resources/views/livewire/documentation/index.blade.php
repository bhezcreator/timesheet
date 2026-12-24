<div class="space-y-4">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Documentation
        </h2>
    </x-slot>
    
    {{-- En-tête --}}
    <div class="flex items-center gap-3">
        <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-blue-50 text-blue-600 shrink-0">
            <i class="las la-book-open text-2xl"></i>
        </div>

        <div>
            <h1 class="text-lg sm:text-xl font-bold text-gray-800 tracking-tight">
                Documentation
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                Guide d'utilisation et présentation des fonctionnalités de l'application
            </p>
        </div>
    </div>

    {{-- Filtres de navigation --}}
    <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm">

        {{-- Filtre des modules --}}
        <div class="mb-6">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider cursor-pointer mb-2">
                <i class="las la-layer-group mr-1 text-blue-500"></i>
                Module
            </label>

            <div class="flex flex-wrap gap-2">
                @foreach($documentation as $key => $tab)
                    <button
                        wire:click="selectTab('{{ $key }}')"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition cursor-pointer
                        {{ $activeTab === $key
                            ? 'bg-blue-600 text-white shadow-sm'
                            : 'bg-gray-50 text-gray-600 hover:bg-gray-100' }}"
                    >
                        <i class="las {{ $tab['icon'] }} text-lg"></i>
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Filtre des sujets --}}
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider cursor-pointer mb-2">
                <i class="las la-list mr-1 text-blue-500"></i>
                Sujet
            </label>

            <div class="flex flex-wrap gap-2">
                @foreach($documentation[$activeTab]['topics'] as $key => $topic)
                    <button
                        wire:click="selectTopic('{{ $key }}')"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
                        {{ $activeTopic === $key
                            ? 'bg-blue-50 text-blue-700 border border-blue-200'
                            : 'bg-gray-50 text-gray-600 border border-transparent hover:bg-gray-100' }}"
                    >
                        <i class="las la-file-alt text-base"></i>
                        {{ $topic['title'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Contenu complet de la documentation --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm min-h-[450px]">

        @if($activeContent)
            {{-- En-tête du contenu --}}
            <div class="px-5 py-5 sm:px-7 border-b border-gray-100">
                <div class="flex flex-wrap items-center gap-2 text-xs text-gray-400 mb-3">
                    <span>{{ $documentation[$activeTab]['label'] }}</span>
                    <i class="las la-angle-right"></i>
                    <span class="text-blue-600 font-medium">
                        {{ $activeContent['title'] }}
                    </span>
                </div>

                <h2 class="text-xl sm:text-2xl font-bold text-gray-800 tracking-tight">
                    {{ $activeContent['title'] }}
                </h2>
            </div>

            {{-- Corps du contenu --}}
            <div class="px-5 py-6 sm:px-7 sm:py-8">
                <div class="text-sm text-gray-600">
                    {{ $activeContent['content'] }}
                </div>

                <!-- Zone vidéo -->
                <div class="w-full overflow-hidden rounded-xl bg-gray-900 mt-6">
                    <iframe
                        class="w-full aspect-video"
                        src="{{ $activeContent['video'] ?? '' }}"
                        title="Lecteur vidéo YouTube"
                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>
        @else
            <div class="flex flex-col items-center justify-center min-h-[450px] text-gray-400">
                <i class="las la-file-alt text-5xl mb-3"></i>
                <p class="text-sm">Aucune documentation disponible.</p>
            </div>
        @endif

    </div>

</div>