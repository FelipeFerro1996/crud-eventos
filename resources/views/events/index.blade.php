<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Eventos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-10">
                            Listagem
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('events.create') }}" class="btn btn-primary w-100">Adicionar</a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <table class="table text-center">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Título</th>
                                <th scope="col">Data</th>
                                <th scope="col">Local</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($events ?? [] as $event)
                                <tr>
                                    <td>{{$event->id ?? ''}}</td>
                                    <td>{{$event->title ?? ''}}</td>
                                    <td>{{$event->event_datetime ?? ''}}</td>
                                    <td>{{$event->location ?? ''}}</td>
                                    <td class="d-flex justify-content-center">
                                        <a class="btn btn-sm m-1 btn-secondary" type="button" href="{{ route('events.edit', $event->id) }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button 
                                            type="button" 
                                            class="btn btn-sm m-1 btn-primary btn-registrations"
                                            data-url="{{ route('eventRegistrations',$event->id) }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalRegistrationsEvent">
                                            <i class="bi bi-people"></i>
                                        </button>

                                        <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="form-confirm"
                                            data-title="Excluir evento?"
                                            data-text="Essa ação não pode ser desfeita!"
                                            data-confirm="Sim, excluir!">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm m-1">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Nenhum evento encontrado</td>
                                </tr>
                            @endforelse
                            
                        </tbody>
                    </table>
                </div>
                @if ($events->hasPages())    
                    <div class="card-footer">
                        {{ $events->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalRegistrationsEvent" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title">Editar</h5>
            </div>

            <div class="modal-body" id="modal-content">
                <p>Carregando...</p>
            </div>

            </div>
        </div>
    </div>
</x-app-layout>
