<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tableau bord Yo Digital
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-5 rounded shadow">
                    <p class="text-sm text-gray-500">Clients actifs</p>
                    <h3 class="text-2xl font-bold">{{ $nombreClients }}</h3>
                </div>

                <div class="bg-white p-5 rounded shadow">
                    <p class="text-sm text-gray-500">Projets</p>
                    <h3 class="text-2xl font-bold">{{ $nombreProjets }}</h3>
                </div>

                <div class="bg-white p-5 rounded shadow">
                    <p class="text-sm text-gray-500">Total facturé ce mois</p>
                    <h3 class="text-2xl font-bold">
                        {{ number_format($totalFacture, 2) }} DH
                    </h3>
                </div>

                <div class="bg-white p-5 rounded shadow">
                    <p class="text-sm text-gray-500">Total encaissé</p>
                    <h3 class="text-2xl font-bold">
                        {{ number_format($totalEncaisse, 2) }} DH
                    </h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-5 rounded shadow">
                        <h3 class="font-bold mb-4">
                            Revenus des 6 derniers mois
                        </h3>

                        <div class="flex items-end gap-4 h-56">
                            @forelse($revenusSixMois as $revenu)
                                <div class="flex-1 text-center">
                                    <div class="bg-blue-600 rounded-t"
                                         style="height: {{ max(20, $revenu->total / 20) }}px">
                                    </div>

                                    <p class="text-xs mt-2">
                                        Mois {{ $revenu->mois }}
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        {{ $revenu->total }} DH
                                    </p>
                                </div>
                            @empty
                                <p class="text-gray-500">
                                    Aucune donnée financière.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded shadow">
                        <h3 class="font-bold mb-4">
                            Tâches en cours
                        </h3>

                        @forelse($tachesEnCours as $tache)
                            <div class="border-b py-3 flex justify-between items-center">
                                <div>
                                    <p class="font-semibold">
                                        {{ $tache->titre }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        Projet:
                                        {{ $tache->projet->titre ?? 'Non défini' }}
                                    </p>
                                </div>

                                <span class="text-sm px-3 py-1 rounded bg-yellow-100 text-yellow-700">
                                    {{ $tache->statut }}
                                </span>
                            </div>
                        @empty
                            <p class="text-gray-500">
                                Aucune tâche en cours.
                            </p>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-5 rounded shadow">
                        <h3 class="font-bold mb-4">
                            Factures en retard
                        </h3>

                        <p class="text-3xl font-bold text-red-600">
                            {{ $facturesEnRetard }}
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded shadow">
                        <h3 class="font-bold mb-4">
                            Deadlines 7 jours
                        </h3>

                        @forelse($deadlines as $deadline)
                            @php
                                $jours = now()->diffInDays($deadline->date_limite, false);

                                $couleur = 'bg-green-100 text-green-700';

                                if ($jours < 2) {
                                    $couleur = 'bg-red-100 text-red-700';
                                } elseif ($jours <= 5) {
                                    $couleur = 'bg-orange-100 text-orange-700';
                                }
                            @endphp

                            <div class="border-b py-3">
                                <p class="font-semibold">
                                    {{ $deadline->titre }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ $deadline->date_limite }}
                                </p>

                                <span class="inline-block mt-2 text-xs px-2 py-1 rounded {{ $couleur }}">
                                    {{ $jours }} jours restants
                                </span>
                            </div>
                        @empty
                            <p class="text-gray-500">
                                Aucune deadline proche.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>