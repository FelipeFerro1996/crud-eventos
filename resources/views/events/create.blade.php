<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Novo Evento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="card">
                <div class="card-body">
                    <form action="{{ empty($event->id) ? route('events.store') : route('events.update', $event->id) }}" method="post">
                        @if (!empty($event->id))
                            @method('PUT')
                        @endif
                        @csrf

                        <div class="row">

                            <div class="col-md-12 p-2">
                                <label for="" class="form-label">Título</label>
                                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') ?? $event->title ?? '' }}">
                                @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-4 p-2">
                                <label for="" class="form-label">Data Evento</label>
                                <input type="datetime-local" name="event_datetime" id="event_datetime" class="form-control @error('event_datetime') is-invalid @enderror" value="{{ old('event_datetime') ?? $event->event_datetime ?? '' }}">
                                @error('event_datetime')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-4 p-2">
                                <label for="" class="form-label">Local</label>
                                <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') ?? $event->location ?? '' }}">
                                @error('location')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-4 p-2">
                                <label for="" class="form-label">Capacidade</label>
                                <input type="number" name="capacity" id="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity') ?? $event->capacity ?? '' }}">
                                @error('capacity')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-12 p-2">
                                <label for="" class="form-label">Descrição</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="3">{{ old('description') ?? $event->description ?? '' }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-floppy"></i>
                                    Salvar
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
