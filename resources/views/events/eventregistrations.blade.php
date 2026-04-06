<div class="card">
    <div class="card-body">
        Inscritos no evento
    </div>
    <div class="card-body">
        <table class="table text-center">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Data Inscrição</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations ?? [] as $registration)
                    <tr>
                        <td>{{$registration->id ?? ''}}</td>
                        <td>{{$registration->user->name ?? ''}}</td>
                        <td>{{$registration->data_registro_formatada ?? ''}}</td>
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