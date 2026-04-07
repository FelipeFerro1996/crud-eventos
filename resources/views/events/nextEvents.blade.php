<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Próximos Eventos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="row g-3">
                @foreach ($events as $event)
                    <div class="col-md-4 d-flex">
                        <div class="card w-100" style="width: 18rem;">
                            <div class="card-body">
                                <h5 class="card-title">{{$event->title ?? ''}}</h5>
                                <h6 class="card-subtitle mb-2 text-body-secondary">Data: {{$event->data_formatada}}</h6>
                                <p class="card-text">{{$event->description??''}}</p>

                                <div class="d-flex justify-content-around p-2">
                                    @if ($event->inscricaoUsuariosLogado)
                                       
                                        <form action="{{ route('events.cancel', $event->inscricaoUsuariosLogado->id) }}" method="POST" class="form-confirm"
                                            data-title="Cancelar inscrição?"
                                            data-text="Você realmente deseja cancelar sua inscrição?"
                                            data-confirm="Sim, cancelar!">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-warning btn-sm">Cancelar</button>
                                        </form>

                                    @else
                                    
                                        <form action="{{ route('events.register') }}" method="POST" class="form-confirm" 
                                            data-title="Confirmar inscrição?"
                                            data-text="Deseja se inscrever neste evento?"
                                            data-confirm="Sim, inscrever!">
                                            @csrf
                                            <input type="hidden" name="event_id" value="{{ $event->id }}">
                                            <button class="btn btn-success btn-sm">Inscrever-se</button>
                                        </form>

                                    @endif
                                </div>
                                
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
