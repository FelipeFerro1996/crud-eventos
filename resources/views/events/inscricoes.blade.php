<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Minhas Inscrições') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="card">

                <div class="card-body">
                    <table class="table text-center">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Título</th>
                                <th scope="col">Data</th>
                                <th scope="col">Local</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($events ?? [] as $event)
                                <tr>
                                    <td>{{$event->id ?? ''}}</td>
                                    <td>{{$event->title ?? ''}}</td>
                                    <td>{{$event->event_datetime ?? ''}}</td>
                                    <td>{{$event->location ?? ''}}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Nenhuma inscrição encontrado</td>
                                </tr>
                            @endforelse
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
