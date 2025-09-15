<x-layouts.app>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tarefas') }}
            </h2>
            <a href="{{ route('tarefas.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Nova Tarefa
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($tarefas->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 text-left">Título</th>
                                        <th class="px-4 py-2 text-left">Prioridade</th>
                                        <th class="px-4 py-2 text-left">Prazo</th>
                                        <th class="px-4 py-2 text-left">Status</th>
                                        <th class="px-4 py-2 text-left">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tarefas as $tarefa)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-2">
                                                <div class="font-medium">{{ $tarefa->titulo }}</div>
                                                <div class="text-sm text-gray-500">{{ Str::limit($tarefa->descricao, 50) }}</div>
                                            </td>
                                            <td class="px-4 py-2">
                                                <span class="px-2 py-1 text-xs rounded-full 
                                                    {{ $tarefa->prioridade == 3 ? 'bg-red-100 text-red-800' : 
                                                       ($tarefa->prioridade == 2 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                                    {{ $tarefa->prioridade == 3 ? 'Alta' : ($tarefa->prioridade == 2 ? 'Média' : 'Baixa') }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">{{ $tarefa->prazo->format('d/m/Y') }}</td>
                                            <td class="px-4 py-2">
                                                <span class="px-2 py-1 text-xs rounded-full {{ $tarefa->concluida ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                    {{ $tarefa->concluida ? 'Concluída' : 'Pendente' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('tarefas.show', $tarefa) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                                                    <a href="{{ route('tarefas.edit', $tarefa) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                                                    <form action="{{ route('tarefas.destroy', $tarefa) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">Excluir</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-gray-500 text-lg mb-4">Nenhuma tarefa encontrada</div>
                            <a href="{{ route('tarefas.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Criar primeira tarefa
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>