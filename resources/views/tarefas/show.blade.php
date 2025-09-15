<x-layouts.app>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalhes da Tarefa') }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('tarefas.edit', $tarefa) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    Editar
                </a>
                <a href="{{ route('tarefas.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $tarefa->titulo }}</h3>
                            <div class="flex items-center space-x-4 mt-2">
                                <span class="px-3 py-1 text-sm rounded-full 
                                    {{ $tarefa->prioridade == 3 ? 'bg-red-100 text-red-800' : 
                                       ($tarefa->prioridade == 2 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                    Prioridade: {{ $tarefa->prioridade == 3 ? 'Alta' : ($tarefa->prioridade == 2 ? 'Média' : 'Baixa') }}
                                </span>
                                <span class="px-3 py-1 text-sm rounded-full {{ $tarefa->concluida ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $tarefa->concluida ? 'Concluída' : 'Pendente' }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Descrição</h4>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p class="text-gray-900 whitespace-pre-wrap">{{ $tarefa->descricao }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Prazo</h4>
                                <p class="text-lg font-semibold text-gray-900">{{ $tarefa->prazo->format('d/m/Y') }}</p>
                                <p class="text-sm text-gray-500">
                                    @if($tarefa->prazo->isToday())
                                        Vence hoje
                                    @elseif($tarefa->prazo->isFuture())
                                        Faltam {{ $tarefa->prazo->diffInDays() }} dias
                                    @else
                                        Atrasado há {{ $tarefa->prazo->diffInDays() }} dias
                                    @endif
                                </p>
                            </div>

                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Criado em</h4>
                                <p class="text-lg font-semibold text-gray-900">{{ $tarefa->created_at->format('d/m/Y H:i') }}</p>
                                @if($tarefa->updated_at != $tarefa->created_at)
                                    <p class="text-sm text-gray-500">Atualizado em {{ $tarefa->updated_at->format('d/m/Y H:i') }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <div class="flex items-center justify-between">
                                <form action="{{ route('tarefas.destroy', $tarefa) }}" method="POST" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        Excluir Tarefa
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>