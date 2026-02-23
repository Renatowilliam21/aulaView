<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula Laravel - Prof. Renato William</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&display=swap');
        .font-mono { font-family: 'Fira Code', monospace; }
        .animate-fade-in { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-900 text-white overflow-hidden"
      x-data="{ slide: 1, totalSlides: 30 }"
      @keydown.right.window="slide < totalSlides ? slide++ : null"
      @keydown.left.window="slide > 1 ? slide-- : null">

    {{-- Barra de Progresso Superior --}}
    <div class="fixed top-0 left-0 w-full h-1 bg-slate-800 z-50">
        <div class="h-full bg-red-600 transition-all duration-500" :style="'width: ' + (slide * (100/totalSlides)) + '%'"></div>
    </div>

    {{-- Container Principal --}}
    <div class="h-screen w-full flex items-center justify-center p-6">

        <template x-if="slide === 1">
            <div class="max-w-4xl w-full p-12 bg-gray-800 rounded-xl shadow-2xl border-l-8 border-red-600 animate-fade-in text-center md:text-left">
                <header class="mb-10">
                    <h1 class="text-6xl font-extrabold text-red-500 mb-2">Laravel</h1>
                    <p class="text-3xl text-white font-light tracking-wide italic">Revisão: Controllers, Rotas e Views</p>
                </header>

                <main class="grid grid-cols-1 md:grid-cols-2 gap-8 border-t border-gray-700 pt-8">
                    <div>
                        <h3 class="text-red-400 font-mono text-sm uppercase mb-1 tracking-tighter">// Disciplina</h3>
                        <p class="text-2xl font-semibold uppercase tracking-tight">Programação Web 1</p>
                        <p class="text-slate-400 text-sm font-mono">Análise e Desenv. de Sistemas</p>
                    </div>
                    <div class="text-right flex flex-col justify-end">
                        <span class="text-xs font-mono text-slate-500 uppercase">Professor</span>
                        <span class="text-2xl font-bold text-white tracking-tight border-b-2 border-red-600 inline-block ml-auto">Renato William R. de Souza</span>
                    </div>
                </main>
            </div>
        </template>

        <template x-if="slide === 2">
            <div class="max-w-5xl w-full animate-fade-in">
                <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6">
                    <div class="bg-red-600 p-2 rounded shadow-lg text-white">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                    </div>
                    <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Criando Controllers</h1>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-6">
                        <div class="bg-black p-5 rounded border border-slate-700 shadow-inner">
                            <p class="text-red-400 font-mono text-xs mb-2 tracking-widest">// Terminal Artisan</p>
                            <code class="text-green-400 text-lg font-mono">php artisan make:controller <span class="text-white">SiteController</span></code>
                        </div>
                        <div class="bg-slate-800 p-6 rounded-lg border-l-4 border-slate-600">
                            <h2 class="text-red-400 font-bold mb-2 uppercase text-xs tracking-widest italic">// Papel no MVC</h2>
                            <p class="text-slate-300 leading-relaxed text-lg italic">
                                Atua como o "cérebro": recebe a requisição, decide o que fazer e entrega a resposta.
                            </p>
                        </div>
                    </div>
                    <div class="bg-slate-800 p-8 rounded-lg border-t-4 border-red-600">
                        <h2 class="text-red-400 font-bold mb-4 uppercase text-xs tracking-widest">// Boas Práticas</h2>
                        <ul class="space-y-4 text-sm font-mono">
                            <li class="flex items-center gap-2">✅ <span class="text-green-300 underline underline-offset-4">return</span> view('nome');</li>
                            <li class="flex items-center gap-2 text-slate-500 italic">❌ echo "Conteúdo";</li>
                            <li class="flex items-center gap-2">✅ Métodos claros: <span class="text-blue-300 underline">index, show, store</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="slide === 3">
            <div class="max-w-5xl w-full animate-fade-in">
                <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Definindo Rotas Básicas</h1>
                </div>

                <div class="bg-slate-800 p-8 rounded-xl border border-slate-700 shadow-2xl mb-8">
                    <p class="text-red-400 font-mono text-sm mb-4">// Arquivo: routes/web.php</p>
                    <div class="bg-black p-6 rounded-lg font-mono text-2xl border border-slate-600 text-center">
                        <span class="text-blue-400">Route</span><span class="text-white">::</span><span class="text-yellow-300">get</span>(<span class="text-green-400">'/sobre'</span>, [<span class="text-blue-300">MainController</span>::<span class="text-blue-300">class</span>, <span class="text-green-400">'index'</span>]);
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 text-center text-xs font-mono">
                        <div class="p-3 bg-slate-900 rounded border border-slate-700">
                            <span class="text-red-400 block mb-1">MÉTODO</span>
                            <span class="text-white text-base font-bold">GET</span>
                        </div>
                        <div class="p-3 bg-slate-900 rounded border border-slate-700">
                            <span class="text-red-400 block mb-1">URL</span>
                            <span class="text-white text-base">/sobre</span>
                        </div>
                        <div class="p-3 bg-slate-900 rounded border border-slate-700">
                            <span class="text-red-400 block mb-1">CONTROLLER</span>
                            <span class="text-white text-base text-[10px] md:text-base">MainController</span>
                        </div>
                        <div class="p-3 bg-slate-900 rounded border border-slate-700">
                            <span class="text-red-400 block mb-1">FUNÇÃO</span>
                            <span class="text-white text-base">index</span>
                        </div>
                    </div>
                </div>


            </div>
        </template>

        <template x-if="slide === 4">
            <div class="max-w-5xl w-full animate-fade-in">
                <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Fluxo de Dados: Controller ➔ View</h1>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                        <h2 class="text-red-400 font-mono text-xs mb-3 uppercase tracking-widest">// No Controller</h2>
                        <pre class="text-xs font-mono leading-relaxed bg-black/50 p-4 rounded text-blue-300">
<span class="text-purple-400">public function</span> <span class="text-yellow-300">index</span>($id, $nome) {
    <span class="text-purple-400">return</span> view(<span class="text-green-400">'home'</span>, [
        <span class="text-white">'id'</span> => $id,
        <span class="text-white">'nome'</span> => $nome
    ]);
}</pre>
                    </div>

                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                        <h2 class="text-red-400 font-mono text-xs mb-3 uppercase tracking-widest">// No Blade (.blade.php)</h2>
                        <div class="bg-black/50 p-4 rounded font-mono text-sm border border-slate-600 h-full flex flex-col justify-center">
                            <p class="text-white">ID: <span class="text-red-500">@{{ $id }}</span></p>
                            <p class="text-white mt-2">Nome: <span class="text-red-500">@{{ $nome }}</span></p>
                            <div class="mt-4 pt-4 border-t border-slate-700 italic text-[10px] text-slate-500">
                                Dica: Use nomes idênticos no Controller e na View!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

<template x-if="slide === 5">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">3 Formas de Enviar Dados</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Opção 1: Array Associativo --}}
            <div class="bg-slate-800 p-5 rounded-xl border border-slate-700 hover:border-red-500 transition-colors">
                <span class="bg-red-600 text-[10px] px-2 py-1 rounded-full font-bold uppercase">Opção 01</span>
                <h2 class="text-white font-bold mt-3 mb-2 font-mono text-sm underline decoration-red-500">Array Associativo</h2>
                <p class="text-xs text-slate-400 mb-4">A forma clássica e explícita.</p>
                <pre class="text-[10px] font-mono bg-black p-3 rounded text-blue-300">
return view('home', [
    'nome' => $nome,
    'idade' => $idade
]);</pre>
            </div>

            {{-- Opção 2: Método with() --}}
            <div class="bg-slate-800 p-5 rounded-xl border border-slate-700 hover:border-red-500 transition-colors">
                <span class="bg-red-600 text-[10px] px-2 py-1 rounded-full font-bold uppercase">Opção 02</span>
                <h2 class="text-white font-bold mt-3 mb-2 font-mono text-sm underline decoration-red-500">Método with()</h2>
                <p class="text-xs text-slate-400 mb-4">Ideal para encadeamento de dados.</p>
                <pre class="text-[10px] font-mono bg-black p-3 rounded text-blue-300">
return view('home')
    ->with('nome', $nome)
    ->with('idade', $idade);</pre>
            </div>

            {{-- Opção 3: Função compact() --}}
            <div class="bg-slate-800 p-5 rounded-xl border border-slate-700 hover:border-red-500 transition-colors">
                <span class="bg-red-600 text-[10px] px-2 py-1 rounded-full font-bold uppercase">Opção 03</span>
                <h2 class="text-white font-bold mt-3 mb-2 font-mono text-sm underline decoration-red-500 text-yellow-400 font-bold">Função compact()</h2>
                <p class="text-xs text-slate-400 mb-4 italic">A mais usada na comunidade.</p>
                <pre class="text-[10px] font-mono bg-black p-3 rounded text-blue-300">
$nome = 'Renato';
$idade = 40;

return view('home',
    compact('nome', 'idade')
);</pre>
            </div>
        </div>

        {{-- Explicação das Vantagens --}}
        <div class="mt-8 grid grid-cols-2 gap-6 items-center">
            <div class="bg-red-900/10 p-6 rounded-lg border border-red-500/20">
                <h3 class="text-red-400 font-bold text-sm uppercase mb-2 italic tracking-widest">// Por que usar Compact?</h3>
                <p class="text-sm text-slate-300 leading-relaxed">
                    A função <code class="bg-black text-white px-1">compact()</code> cria um array onde o <strong>nome da chave</strong> é o mesmo <strong>nome da variável</strong>. É mais rápido de escrever e evita erros de digitação duplicados.
                </p>
            </div>

            <div class="text-slate-400 text-xs italic space-y-2">
                <p>💡 <strong class="text-white">Dica Prática:</strong> Se você mudar o nome da variável no Controller, lembre-se de atualizar o nome dentro do <code class="bg-slate-700 text-white px-1 italic">compact('...')</code>.</p>
                <p>🛠️ <strong class="text-white">Debug:</strong> Use <code class="bg-slate-700 text-white px-1 italic">dd($variavel)</code> no Controller para testar os dados antes de enviá-los à View.</p>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 6">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Parâmetros Opcionais</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Definição na Rota --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// 1. Rota (Arquivo web.php)</h2>
                    <p class="text-sm text-slate-400 mb-3">Use a interrogação <span class="text-red-500 font-bold">?</span> no nome do parâmetro:</p>
                    <div class="bg-black p-4 rounded font-mono text-sm border border-slate-600">
                        <span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/agenda/{nome?}/{cargo?}'</span>, ...);
                    </div>
                </div>

                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// 2. Controller (Valor Padrão)</h2>
                    <pre class="text-xs font-mono leading-relaxed bg-black/50 p-4 rounded text-blue-300">
public function agenda($nome = <span class="text-green-400">'Visitante'</span>, $cargo = <span class="text-green-400">null</span>) {
    return view('agenda', [
        'nome' => $nome,
        'cargo' => $cargo ?? <span class="text-green-400">'Não informado'</span>
    ]);
}</pre>
                </div>
            </div>

            {{-- Exemplos de Acesso --}}
            <div class="space-y-4">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest">// Comportamento na URL</h2>

                <div class="bg-slate-800 p-4 rounded-lg border-l-4 border-blue-500">
                    <p class="text-xs font-mono text-slate-500 italic">Acesso sem parâmetros:</p>
                    <code class="text-white">/agenda</code>
                    <span class="text-slate-500">➔</span> <span class="text-green-400 text-sm">Nome: Visitante</span>
                </div>

                <div class="bg-slate-800 p-4 rounded-lg border-l-4 border-yellow-500">
                    <p class="text-xs font-mono text-slate-500 italic">Acesso com 1 parâmetro:</p>
                    <code class="text-white">/agenda/Renato</code>
                    <span class="text-slate-500">➔</span> <span class="text-green-400 text-sm">Nome: Renato</span>
                </div>

                <div class="bg-slate-800 p-4 rounded-lg border-l-4 border-green-500">
                    <p class="text-xs font-mono text-slate-500 italic">Acesso completo:</p>
                    <code class="text-white">/agenda/Renato/Professor</code>
                    <span class="text-slate-500">➔</span> <span class="text-green-400 text-sm">Cargo: Professor</span>
                </div>

                <div class="mt-6 bg-red-900/20 p-4 rounded border border-red-500/30">
                    <h3 class="text-red-400 font-bold text-xs uppercase mb-2 italic">⚠️ Regra de Ouro</h3>
                    <p class="text-[11px] text-slate-300">
                        Se a rota tem um parâmetro opcional, o argumento correspondente no Controller <strong>DEVE</strong> ter um valor padrão (ex: <code class="bg-black text-white">$nome = null</code>).
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
<template x-if="slide === 7">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Restrições de Rota (Constraints)</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Coluna 1: Sintaxe com Regex --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// Uso de Expressão Regular (Regex)</h2>
                    <div class="bg-black p-4 rounded font-mono text-xs border border-slate-600 leading-relaxed">
                        <span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/user/{nome}'</span>, ...)<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;-><span class="text-yellow-300">where</span>(<span class="text-green-400">'nome'</span>, <span class="text-green-400">'[A-Za-z]+'</span>);
                    </div>
                </div>

                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// Helpers de Atalho (Recomendado)</h2>
                    <div class="space-y-3">
                        <div class="bg-black/40 p-2 rounded font-mono text-[10px] border border-slate-700">
                            <span class="text-slate-500">// Apenas números</span><br>
                            -><span class="text-yellow-300">whereNumber</span>(<span class="text-green-400">'id'</span>)
                        </div>
                        <div class="bg-black/40 p-2 rounded font-mono text-[10px] border border-slate-700">
                            <span class="text-slate-500">// Apenas letras</span><br>
                            -><span class="text-yellow-300">whereAlpha</span>(<span class="text-green-400">'nome'</span>)
                        </div>
                        <div class="bg-black/40 p-2 rounded font-mono text-[10px] border border-slate-700">
                            <span class="text-slate-500">// Alfanumérico</span><br>
                            -><span class="text-yellow-300">whereAlphaNumeric</span>(<span class="text-green-400">'slug'</span>)
                        </div>
                    </div>
                </div>
            </div>

            {{-- Coluna 2: Resultado e Prática --}}
            <div class="space-y-4 bg-slate-800/50 p-6 rounded-xl border border-slate-700">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest">// O que acontece na prática?</h2>

                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="text-green-500 font-bold mt-1 text-xl">✓</div>
                        <div>
                            <p class="text-sm font-bold">Requisição Válida</p>
                            <p class="text-xs text-slate-400 font-mono">/user/renato</p>
                            <p class="text-[10px] text-green-400 font-mono">Status: 200 OK</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="text-red-500 font-bold mt-1 text-xl">✗</div>
                        <div>
                            <p class="text-sm font-bold">Requisição Inválida</p>
                            <p class="text-xs text-slate-400 font-mono">/user/123</p>
                            <p class="text-[10px] text-red-400 font-mono">Status: 404 Not Found</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 p-4 bg-black/30 rounded border-dashed border border-slate-600">
                    <h3 class="text-white text-xs font-bold mb-2 tracking-wide italic">💡 Global Patterns (Reuso)</h3>
                    <p class="text-[11px] text-slate-400 leading-relaxed">
                        Definindo <code class="text-red-400">Route::pattern('id', '[0-9]+')</code> no <strong>RouteServiceProvider</strong>, todos os parâmetros nomeados 'id' no projeto serão validados automaticamente.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 8">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Rotas Nomeadas (Named Routes)</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Definição da Rota --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// 1. Definindo o Nome (web.php)</h2>
                    <div class="bg-black p-4 rounded font-mono text-sm border border-slate-600 leading-relaxed">
                        <span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/contato-da-empresa'</span>, ...)<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;-><span class="text-yellow-300">name</span>(<span class="text-green-400">'site.contato'</span>);
                    </div>
                </div>

                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// 2. Usando na View (Blade)</h2>
                    <div class="bg-black/50 p-4 rounded font-mono text-sm border border-slate-600">
                        <span class="text-slate-500 italic">&lt;!-- Gerando link dinamicamente --&gt;</span><br>
                        &lt;a href="<span class="text-red-400">@{{ route('site.contato') }}</span>"&gt;Contato&lt;/a&gt;
                    </div>
                </div>
            </div>

            {{-- Vantagens e Teoria --}}
            <div class="bg-slate-800/50 p-6 rounded-xl border border-slate-700 flex flex-col justify-between">
                <div>
                    <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest mb-4">// Por que usar?</h2>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="bg-red-600/20 p-1 rounded text-red-500 mt-1">✓</div>
                            <p class="text-sm"><strong class="text-white">Desacoplamento:</strong> A URL pode mudar de <code class="bg-black px-1 italic">/contato</code> para <code class="bg-black px-1 italic">/fale-conosco</code> sem quebrar nenhum link do site.</p>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="bg-red-600/20 p-1 rounded text-red-500 mt-1">✓</div>
                            <p class="text-sm"><strong class="text-white">Segurança:</strong> Menos erros de digitação de URLs longas em menus e formulários.</p>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="bg-red-600/20 p-1 rounded text-red-500 mt-1">✓</div>
                            <p class="text-sm"><strong class="text-white">Redirecionamento:</strong> No Controller, você pode usar <code class="bg-black px-1 italic text-blue-300">return redirect()->route('site.contato')</code>.</p>
                        </li>
                    </ul>
                </div>

                <div class="mt-6 p-4 bg-red-900/20 rounded border border-red-500/30">
                    <p class="text-[11px] text-slate-300 italic">
                        <strong>Exemplo Prático:</strong> Imagine um sistema com 50 links para a página de "Preços". Se você mudar a URL em <code class="text-white">web.php</code>, todos os 50 links se atualizam sozinhos se estiverem usando o nome da rota.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 9">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-6 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Arquitetura de Rotas do Projeto</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Grupo 1: Rotas Principais --}}
            <div class="space-y-4">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest italic">// Rotas Públicas (Site)</h2>
                <div class="bg-slate-800 p-4 rounded-lg border border-slate-700 text-[11px] font-mono space-y-2">
                    <p><span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/'</span>, ...)-><span class="text-yellow-300">name</span>(<span class="text-white">'site.index'</span>);</p>
                    <p><span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/aula'</span>, ...)-><span class="text-yellow-300">name</span>(<span class="text-white">'aula'</span>);</p>
                    <p><span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/sobrenos'</span>, ...)-><span class="text-yellow-300">name</span>(<span class="text-white">'site.sobrenos'</span>);</p>
                    <div class="bg-black/50 p-2 rounded border border-red-900/30 mt-2">
                        <p class="text-slate-500">// Rota com Parâmetros e Where</p>
                        <p><span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/contato/{nome?}/...'</span>, ...)</p>
                        <p class="pl-4">-><span class="text-yellow-300">where</span>([...])-><span class="text-yellow-300">name</span>(<span class="text-white">'site.contato'</span>);</p>
                    </div>
                </div>
            </div>

            {{-- Grupo 2: Rotas de App (Prefixo) --}}
            <div class="space-y-4">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest italic">// Grupo Administrativo (/app)</h2>
                <div class="bg-slate-800 p-4 rounded-xl border border-red-600/30">
                    <div class="bg-black p-4 rounded font-mono text-[11px] border border-slate-700">
                        <p><span class="text-purple-400">Route</span>::<span class="text-yellow-300">prefix</span>(<span class="text-green-400">'/app'</span>)->group(<span class="text-purple-400">function</span>() {</p>
                        <p class="pl-4 mt-1 underline decoration-slate-700 underline-offset-4 font-bold text-white tracking-widest">Nomes Padronizados:</p>
                        <ul class="pl-8 mt-2 space-y-1 text-slate-300">
                            <li>➔ <span class="text-white">'app.clientes'</span></li>
                            <li>➔ <span class="text-white">'app.fornecedores'</span></li>
                            <li>➔ <span class="text-white">'app.produtos'</span></li>
                        </ul>
                        <p class="mt-1 text-purple-400">});</p>
                    </div>
                </div>

                {{-- Exemplo de Chamada no Blade --}}
                <div class="bg-red-900/10 p-4 rounded-lg border border-red-500/20">
                    <h3 class="text-white text-[10px] font-bold uppercase mb-2">Exemplo no Menu Blade:</h3>
                    <code class="text-[10px] bg-black p-1 rounded text-green-400">
                    &lt;a href="@{{ route('app.produtos') }}"&gt;Estoque&lt;/a&gt;
                    </code>
                </div>
            </div>
        </div>



        <div class="mt-6 flex gap-4 text-[10px] font-mono text-slate-500 bg-black/20 p-3 rounded">
            <span class="text-red-500 font-bold">Resumo:</span>
            <span>O prefixo <b class="text-slate-300">/app</b> organiza a URL, enquanto o ponto no name (<b class="text-slate-300">app.</b>) organiza a lógica da sua aplicação.</span>
        </div>
    </div>
</template>

<template x-if="slide === 10">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Agrupamento de Rotas (Prefix)</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Teoria e Código --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// Organização no web.php</h2>
                    <div class="bg-black p-4 rounded font-mono text-[12px] border border-slate-600 leading-relaxed text-blue-300">
                        <span class="text-purple-400">Route</span>::prefix(<span class="text-green-400">'/cadastro'</span>)->group(<span class="text-purple-400">function</span>() {<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-slate-500">// URL: /cadastro/clientes</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/clientes'</span>, ...);<br><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-slate-500">// URL: /cadastro/fornecedores</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/fornecedores'</span>, ...);<br>
                        });
                    </div>
                </div>

                <div class="bg-red-900/10 p-5 rounded-xl border border-red-500/20">
                    <h3 class="text-white text-xs font-bold mb-2 uppercase italic tracking-widest">🚀 Dica Avançada: Prefixando Nomes</h3>
                    <p class="text-[11px] text-slate-300 mb-3 leading-relaxed">
                        Podemos prefixar o <strong>nome</strong> das rotas no grupo para gerar nomes como <code class="text-red-400">cadastro.clientes</code> automaticamente:
                    </p>
                    <code class="text-[10px] block bg-black p-2 rounded text-blue-300">
                        Route::name('cadastro.')->prefix('/cadastro')->group(...)
                    </code>
                </div>
            </div>

            {{-- Impacto Visual --}}
            <div class="bg-slate-800/50 p-6 rounded-xl border border-slate-700 flex flex-col justify-center">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest mb-6 italic text-center text-red-500 font-bold">// Resultado Estrutural</h2>

                <table class="w-full text-sm font-mono">
                    <thead>
                        <tr class="border-b border-slate-700 text-slate-500">
                            <th class="pb-2 text-left">URL Final</th>
                            <th class="pb-2 text-left">Nome da Rota</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-300">
                        <tr>
                            <td class="py-3">/cadastro/clientes</td>
                            <td class="py-3 text-green-400">cadastro.clientes</td>
                        </tr>
                        <tr class="border-t border-slate-800">
                            <td class="py-3">/cadastro/fornecedores</td>
                            <td class="py-3 text-green-400">cadastro.fornecedores</td>
                        </tr>
                        <tr class="border-t border-slate-800">
                            <td class="py-3">/cadastro/produtos</td>
                            <td class="py-3 text-green-400">cadastro.produtos</td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-8 p-4 bg-black/40 rounded border border-slate-700">
                    <p class="text-[11px] text-slate-400 italic">
                        No Blade, o link ficaria: <br>
                        <span class="text-yellow-300">@{{ route('cadastro.clientes') }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 11">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 012-2h2a2 2 0 012 2v16m-10 0V3a2 2 0 00-2-2H9a2 2 0 00-2 2v18m-5 0h20"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Análise de Agrupamento Real</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">
            {{-- Código Fonte --}}
            <div class="space-y-4">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest">// Código Implementado</h2>
                <div class="bg-black p-6 rounded-xl border border-slate-700 font-mono text-[11px] leading-relaxed shadow-2xl">
                    <p class="text-purple-400">Route</p>::<span class="text-yellow-300">prefix</span>(<span class="text-green-400">'/app'</span>)-><span class="text-yellow-300">group</span>(<span class="text-purple-400">function</span>() {
                    <div class="pl-6 mt-2 space-y-3">
                        <p class="border-l border-slate-700 pl-2">
                            <span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/clientes'</span>, ...)<br>
                            &nbsp;&nbsp;&nbsp;&nbsp;-><span class="text-yellow-300">name</span>(<span class="text-white">'app.clientes'</span>);
                        </p>
                        <p class="border-l border-slate-700 pl-2">
                            <span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/fornecedores'</span>, ...)<br>
                            &nbsp;&nbsp;&nbsp;&nbsp;-><span class="text-yellow-300">name</span>(<span class="text-white">'app.fornecedores'</span>);
                        </p>
                        <p class="border-l border-slate-700 pl-2">
                            <span class="text-blue-400">Route</span>::get(<span class="text-green-400">'/produtos'</span>, ...)<br>
                            &nbsp;&nbsp;&nbsp;&nbsp;-><span class="text-yellow-300">name</span>(<span class="text-white">'app.produtos'</span>);
                        </p>
                    </div>
                    <p class="mt-2 text-purple-400">});</p>
                </div>
            </div>

            {{-- Explicação do Mapeamento --}}
            <div class="flex flex-col justify-between">
                <div class="bg-slate-800 p-6 rounded-xl border-r-4 border-red-600 shadow-lg">
                    <h2 class="text-red-400 font-bold mb-4 uppercase text-xs tracking-widest italic">// O que o Laravel entende?</h2>

                    <div class="space-y-4">
                        <div class="bg-slate-900 p-3 rounded border border-slate-700">
                            <span class="text-[10px] text-slate-500 block uppercase tracking-tighter">Requisição via Browser:</span>
                            <span class="text-white font-mono text-sm">http://localhost:8000<span class="text-red-500 font-bold">/app/clientes</span></span>
                        </div>

                        <div class="bg-slate-900 p-3 rounded border border-slate-700">
                            <span class="text-[10px] text-slate-500 block uppercase tracking-tighter">Chamada via Blade:</span>
                            <span class="text-green-400 font-mono text-sm underline decoration-slate-600 underline-offset-4">@{{ route('app.clientes') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 p-5 bg-black/40 rounded-lg border border-dashed border-slate-600">
                    <h3 class="text-white text-xs font-bold mb-2 uppercase tracking-widest italic">📌 Observação de Aula</h3>
                    <p class="text-[11px] text-slate-400 leading-relaxed">
                        Note que o prefixo <strong>'/app'</strong> afeta apenas a <span class="text-white font-bold italic">URL no navegador</span>.
                        O nome da rota <strong>'app.clientes'</strong> é definido manualmente dentro do método <span class="text-red-400 font-mono">->name()</span> para manter a consistência lógica.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 12">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Blade: O Motor de Views</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- O que é e Sintaxe --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Por que usar o Blade?</h2>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-2">
                            <span class="text-red-500">➔</span> Arquivos com extensão <code class="bg-black px-1 text-red-400">.blade.php</code>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-red-500">➔</span> Código mais limpo que o PHP puro
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-red-500">➔</span> Proteção automática contra ataques XSS
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-red-500">➔</span> Compilado em PHP puro para performance
                        </li>
                    </ul>
                </div>

                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Exibindo Dados</h2>
                    <div class="space-y-4 font-mono text-xs">
                        <div class="bg-black/50 p-3 rounded border border-slate-700">
                            <p class="text-slate-500 mb-1 italic"># Forma Blade (Elegante)</p>
                            <code class="text-green-400">@{{ $nome }}</code>
                        </div>
                        <div class="bg-black/50 p-3 rounded border border-slate-700 opacity-50">
                            <p class="text-slate-500 mb-1 italic"># Forma PHP Puro (Verbosa)</p>
                            <code class="text-slate-300">&lt;?php echo htmlspecialchars($nome); ?&gt;</code>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Diretivas Comuns --}}
            <div class="bg-slate-800/50 p-6 rounded-xl border border-slate-700 relative overflow-hidden">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest mb-6 italic">// Diretivas Essenciais</h2>

                <div class="space-y-4">
                    <div class="bg-slate-900 p-4 rounded-lg border-l-4 border-red-600">
                        <p class="text-white font-bold text-sm mb-1">Condicionais</p>
                        <code class="text-[10px] text-blue-300">@@if($idade >= 18) ... @@else ... @@endif</code>
                    </div>

                    <div class="bg-slate-900 p-4 rounded-lg border-l-4 border-red-600">
                        <p class="text-white font-bold text-sm mb-1">Repetições (Loops)</p>
                        <code class="text-[10px] text-blue-300">@@foreach($users as $user) ... @@endforeach</code>
                    </div>

                    <div class="bg-slate-900 p-4 rounded-lg border-l-4 border-red-600">
                        <p class="text-white font-bold text-sm mb-1">Exibição Segura</p>
                        <code class="text-[10px] text-blue-300">@{{ $variavel }}</code>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-red-900/20 rounded border border-red-500/30">
                    <p class="text-[10px] text-slate-300 leading-relaxed italic">
                        <strong>Nota Técnica:</strong> O Blade não adiciona sobrecarga (overhead) à aplicação, pois ele transforma as diretivas em PHP puro e faz cache do resultado.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 13">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Blade: Por onde começar?</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">
            {{-- Coluna 1: O que é e Onde mora --}}
            <div class="space-y-6">
                <section class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// Definição Oficial</h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        O Blade é o motor de templates <strong>nativo</strong> do Laravel. Ele não impede o uso de PHP puro, mas incentiva uma sintaxe muito mais limpa.
                    </p>
                    <div class="mt-4 flex gap-2">
                        <span class="px-2 py-1 bg-red-600/20 text-red-400 border border-red-600/50 rounded text-[10px] font-mono">extensão: .blade.php</span>
                    </div>
                </section>

                <section class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// Localização no Projeto</h2>
                    <div class="bg-black p-4 rounded font-mono text-xs border border-slate-600">
                        <span class="text-slate-500">pasta_do_projeto/</span><br>
                        &nbsp;&nbsp;└── <span class="text-yellow-300 font-bold">resources/</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;└── <span class="text-yellow-300 font-bold">views/</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;└── <span class="text-green-400 italic">minha_pagina.blade.php</span>
                    </div>
                </section>
            </div>

            {{-- Coluna 2: Como retornar --}}
            <div class="space-y-6">
                <section class="bg-slate-800 p-6 rounded-xl border-t-4 border-red-600 h-full flex flex-col justify-between">
                    <div>
                        <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// Como chamar a View?</h2>
                        <p class="text-sm text-slate-300 mb-4">Utilizamos o helper global <code class="bg-black text-red-400 px-1 italic font-bold">view()</code> dentro de Rotas ou Controllers.</p>

                        <div class="space-y-4">
                            <div class="bg-black/50 p-3 rounded border border-slate-700">
                                <p class="text-[10px] text-slate-500 mb-1 tracking-widest italic">// Exemplo na Rota</p>
                                <code class="text-blue-300 text-xs">Route::get('/', function() { return view('home'); });</code>
                            </div>
                            <div class="bg-black/50 p-3 rounded border border-slate-700">
                                <p class="text-[10px] text-slate-500 mb-1 tracking-widest italic">// Exemplo no Controller</p>
                                <code class="text-blue-300 text-xs">return view('site.contato');</code>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-red-900/10 rounded-lg border-l-2 border-red-500 italic">
                        <p class="text-[11px] text-slate-400">
                            <strong>Dica Profissional:</strong> Ao usar <code class="text-white italic">'site.contato'</code>, o Laravel busca o arquivo em <code class="text-white italic">views/site/contato.blade.php</code>. O ponto (.) indica subpastas.
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 14">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Do Controller para a View</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">
            {{-- O Código do Controller --}}
            <div class="space-y-4">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest">// FornecedorController.php</h2>
                <div class="bg-black p-5 rounded-xl border border-slate-700 font-mono text-[11px] leading-relaxed shadow-2xl">
                    <p class="text-purple-400">public function</p> <span class="text-yellow-300">index</span>() {<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;$fornecedores = [<span class="text-green-400">'A', 'B', 'C', 'D'</span>];<br><br>
                    &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-purple-400">return</span> view(<span class="text-green-400">'app.fornecedor.index'</span>, <span class="text-blue-400">compact</span>(<span class="text-green-400">'fornecedores'</span>));<br>
                    }
                </div>
            </div>

            {{-- Explicação da Estrutura --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border-l-4 border-red-600">
                    <h2 class="text-red-400 font-bold mb-3 uppercase text-xs tracking-widest italic">// O Caminho das Pastas</h2>
                    <p class="text-sm text-slate-300 mb-4">O ponto <span class="text-red-500 font-bold">(.)</span> no nome da view mapeia a árvore de diretórios:</p>

                    <div class="bg-black/40 p-3 rounded font-mono text-[12px] border border-slate-700">
                        <span class="text-slate-500">resources/views/</span><br>
                        &nbsp;&nbsp;└── <span class="text-white">app/</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;└── <span class="text-white">fornecedor/</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;└── <span class="text-green-400 font-bold italic">index.blade.php</span>
                    </div>
                </div>

                <div class="bg-slate-800 p-5 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-[10px] uppercase mb-2">Por que usar Subpastas?</h2>
                    <p class="text-[11px] text-slate-400 leading-relaxed">
                        Em projetos reais, teremos <span class="text-white">index.blade.php</span> para Clientes, Produtos e Fornecedores. Organizá-los em pastas evita conflitos e facilita encontrar os arquivos.
                    </p>
                </div>
            </div>
        </div>



        <div class="mt-6 p-4 bg-red-900/10 rounded-lg border border-red-500/20 text-center">
            <p class="text-xs font-mono">
                <span class="text-red-400 font-bold">Resumo:</span> No Blade de destino, a variável estará disponível como <span class="text-green-400 font-bold">$fornecedores</span>.
            </p>
        </div>
    </div>
</template>

<template x-if="slide === 15">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Exibindo Dados na View</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Sintaxe Protegida --}}
            <div class="space-y-4">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-green-600 text-[10px] px-2 py-1 font-bold uppercase">Seguro (Padrão)</div>
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// Escape Automático</h2>
                    <div class="bg-black p-4 rounded font-mono text-lg border border-slate-600 mb-4">
                        <span class="text-white">Olá, </span><span class="text-red-500">@{{ $nome }}</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        O Laravel utiliza internamente a função <code class="text-blue-300">htmlspecialchars()</code>. Isso impede que scripts maliciosos (XSS) sejam executados no navegador.
                    </p>
                </div>

                <div class="bg-red-900/10 p-4 rounded-lg border border-red-500/20 italic">
                    <p class="text-[11px] text-slate-400 font-mono">
                        Se <code class="text-white">$nome = "&lt;script&gt;alert(1)&lt;/script&gt;"</code>, o Blade exibirá o texto literal e <strong>não</strong> executará o alerta.
                    </p>
                </div>
            </div>

            {{-- Sintaxe Sem Escape --}}
            <div class="space-y-4">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 relative">
                    <div class="absolute top-0 right-0 bg-red-600 text-[10px] px-2 py-1 font-bold uppercase">Perigoso</div>
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest">// Sem Escape (Raw)</h2>
                    <div class="bg-black p-4 rounded font-mono text-lg border border-slate-600 mb-4">
                        <span class="text-white">Olá, </span><span class="text-yellow-500">{!! '$nome' !!}</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed font-bold">
                        Use apenas quando você confia na origem do dado (ex: HTML vindo do seu próprio banco de dados).
                    </p>
                </div>

                <div class="bg-orange-900/20 p-4 rounded-lg border border-orange-500/30">
                    <h3 class="text-orange-400 text-[10px] font-bold uppercase mb-1">⚠️ Aviso de Segurança</h3>
                    <p class="text-[10px] text-slate-300">
                        <strong>NUNCA</strong> utilize a sintaxe <code class="text-white">{!! '!!' !!}</code> para exibir dados que o usuário digitou em formulários. Isso abre brechas críticas de segurança no seu sistema.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 16">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Comentários e Lógica Blade</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">

            {{-- Tipos de Comentários --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Tipos de Comentários</h2>

                    <div class="space-y-4">
                        <div class="bg-black/50 p-3 rounded border border-slate-700">
                            <p class="text-[10px] text-green-500 mb-1 font-bold"># Comentário Blade (Recomendado)</p>
                            <code class="text-xs text-white">@{{-- Este texto é removido pelo Laravel --}}</code>
                            <p class="text-[9px] text-slate-500 mt-1 italic">Vantagem: Não aparece no "Inspecionar" do navegador.</p>
                        </div>

                        <div class="bg-black/50 p-3 rounded border border-slate-700">
                            <p class="text-[10px] text-yellow-500 mb-1 font-bold"># Comentário HTML</p>
                            <code class="text-xs text-slate-400">&lt;!-- Este texto aparece no código fonte --&gt;</code>
                        </div>

                        <div class="bg-black/50 p-3 rounded border border-slate-700">
                            <p class="text-[10px] text-blue-500 mb-1 font-bold"># Comentário PHP (dentro de diretivas)</p>
                            <code class="text-xs text-slate-400">@@php // Comentário de uma linha @@endphp</code>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Integração PHP e JS --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Integração com JavaScript</h2>
                    <p class="text-xs text-slate-300 mb-3">Se o seu Framework JS (Vue, Alpine) usa <code class="text-red-400 font-bold">@{{ }}</code>, use o arroba para escapar:</p>
                    <div class="bg-black p-4 rounded font-mono text-sm border border-slate-600">
                        <span class="text-yellow-400">@@{{ variavel_js }}</span>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-2">O Blade renderiza apenas: {!! '{{ variavel_js }}' !!}</p>
                </div>

                <div class="bg-red-900/10 p-5 rounded-xl border border-red-500/20">
                    <h3 class="text-white text-xs font-bold mb-2 uppercase tracking-widest italic">💡 Por que usar Blade?</h3>
                    <p class="text-[11px] text-slate-300 leading-relaxed">
                        Embora você possa usar PHP puro com <code class="text-white">&lt;?php ?&gt;</code>, o Blade é <strong>compilado e cacheado</strong>. Ele oferece beleza visual sem sacrificar a performance do servidor.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 17">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Diretivas Condicionais</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">

            {{-- Sintaxe e Estrutura --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Estrutura Básica</h2>
                    <div class="bg-black p-4 rounded font-mono text-xs border border-slate-600 space-y-1">
                        <p class="text-purple-400">@@if($count > 0)</p>
                        <p class="pl-4 text-slate-300">&lt;p&gt;Existem registros!&lt;/p&gt;</p>
                        <p class="text-purple-400">@@elseif($count === 0)</p>
                        <p class="pl-4 text-slate-300">&lt;p&gt;Nenhum registro encontrado.&lt;/p&gt;</p>
                        <p class="text-purple-400">@@else</p>
                        <p class="pl-4 text-slate-300">&lt;p&gt;Erro no sistema.&lt;/p&gt;</p>
                        <p class="text-purple-400">@@endif</p>
                    </div>
                </div>

                <div class="bg-red-900/10 p-5 rounded-xl border border-red-500/20">
                    <h3 class="text-white text-xs font-bold mb-2 uppercase tracking-widest italic">💡 Por que usar?</h3>
                    <p class="text-[11px] text-slate-300 leading-relaxed">
                        Diferente do PHP puro, você não precisa abrir e fechar tags <code class="text-white">&lt;?php ?&gt;</code> a todo momento. O HTML fica limpo e legível.
                    </p>
                </div>
            </div>

            {{-- Exemplo Prático com Fornecedores --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border-l-4 border-red-600">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Aplicação Real (Lista de Fornecedores)</h2>
                    <div class="bg-black/50 p-4 rounded font-mono text-[11px] border border-slate-700">
                        <p class="text-slate-500 mb-2">// Verifica se o array está vazio</p>
                        <p class="text-purple-400">@@if(count($fornecedores) > 0)</p>
                        <p class="pl-4 text-green-400">&lt;ul&gt; ... lista de itens ... &lt;/ul&gt;</p>
                        <p class="text-purple-400">@@else</p>
                        <p class="pl-4 text-yellow-500 font-bold">
                            &lt;div class="alert"&gt;<br>
                            &nbsp;&nbsp;Ainda não há fornecedores cadastrados.<br>
                            &lt;/div&gt;
                        </p>
                        <p class="text-purple-400">@@endif</p>
                    </div>
                </div>

                <div class="p-4 bg-slate-900 rounded border border-slate-700">
    <p class="text-[10px] text-slate-500 uppercase font-bold mb-2">Outras diretivas úteis:</p>
    <ul class="text-[10px] space-y-1 text-slate-400">
        <li><b class="text-blue-400">&#64;unless($condicao)</b>: O inverso do condicional (executa quando falso).</li>
        <li><b class="text-blue-400">&#64;isset($var)</b>: Verifica se a variável existe e não é nula.</li>
        <li><b class="text-blue-400">&#64;empty($var)</b>: Verifica se a variável está vazia ou zerada.</li>
    </ul>
</div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 19">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Loops e Iterações</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">

            {{-- Tipos de Loops --}}
            <div class="space-y-4">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest">// Ferramentas de Repetição</h2>

                <div class="bg-slate-800 p-4 rounded-xl border border-slate-700 space-y-3">
                    <div class="p-3 bg-black/40 rounded border-l-2 border-red-500">
                        <p class="text-white text-xs font-bold">&#64;foreach</p>
                        <p class="text-[10px] text-slate-400">O mais usado. Ideal para arrays e coleções do banco de dados.</p>
                    </div>
                    <div class="p-3 bg-black/40 rounded border-l-2 border-slate-600">
                        <p class="text-white text-xs font-bold">&#64;for / &#64;while</p>
                        <p class="text-[10px] text-slate-400">Para iterações baseadas em contadores ou condições lógicas.</p>
                    </div>
                    <div class="p-3 bg-black/40 rounded border-l-2 border-green-500">
                        <p class="text-white text-xs font-bold">&#64;forelse</p>
                        <p class="text-[10px] text-slate-400">Um "foreach" com um "if" embutido para casos de lista vazia.</p>
                    </div>
                </div>
            </div>

            {{-- O Objeto $loop --}}
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 relative">
                <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// A Variável Mágica $loop</h2>
                <p class="text-xs text-slate-300 mb-4 leading-relaxed">
                    Dentro de um <code class="text-red-400">foreach</code>, o Laravel injeta automaticamente o objeto <code class="text-white">$loop</code>.
                </p>

                <table class="w-full text-[10px] font-mono mb-4 text-slate-400">
                    <tr class="border-b border-slate-700">
                        <td class="py-1 text-blue-400">$loop->index</td>
                        <td class="py-1 text-right italic">Índice atual (começa em 0)</td>
                    </tr>
                    <tr class="border-b border-slate-700">
                        <td class="py-1 text-blue-400">$loop->iteration</td>
                        <td class="py-1 text-right italic">Iteração atual (começa em 1)</td>
                    </tr>
                    <tr class="border-b border-slate-700">
                        <td class="py-1 text-blue-400">$loop->first / last</td>
                        <td class="py-1 text-right italic">Boolean (true se for primeiro/último)</td>
                    </tr>
                    <tr>
                        <td class="py-1 text-blue-400">$loop->count</td>
                        <td class="py-1 text-right italic">Total de itens na coleção</td>
                    </tr>
                </table>

                <div class="bg-black p-3 rounded text-[10px] border border-slate-600">
                    <span class="text-purple-400">&#64;foreach</span>($fornecedores as $f)<br>
                    &nbsp;&nbsp;@{{ $f }} <span class="text-slate-500">&#64;if(!$loop->last)</span> , <span class="text-slate-500">&#64;endif</span><br>
                    <span class="text-purple-400">&#64;endforeach</span>
                </div>
            </div>
        </div>



        <div class="mt-6 p-4 bg-red-900/10 rounded border border-red-500/20 text-center">
            <p class="text-[11px] text-slate-300">
                <strong class="text-white">Dica:</strong> Use o <code class="text-red-400">&#64;foreach</code> sempre que precisar transformar dados do Controller em elementos visuais (Cards, Linhas de Tabela, Menus).
            </p>
        </div>
    </div>
</template>

<template x-if="slide === 20">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Inclusão de Subviews</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">

            {{-- Teoria e Sintaxe --}}
            <div class="space-y-6 text-sm">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Diretiva &#64;include</h2>
                    <p class="text-slate-300 leading-relaxed mb-4">
                        Permite inserir o conteúdo de outra View Blade dentro da View atual. Todas as variáveis da View "pai" ficam disponíveis na View "filha" automaticamente.
                    </p>
                    <div class="bg-black p-4 rounded font-mono text-xs border border-slate-600 text-blue-300">
                        <span class="text-purple-400">&#64;include</span>(<span class="text-green-400">'site.partials.menu'</span>)
                    </div>
                </div>

                <div class="bg-red-900/10 p-5 rounded-xl border border-red-500/20">
                    <h3 class="text-white text-xs font-bold mb-2 uppercase tracking-widest italic">💎 Vantagens do Reuso</h3>
                    <ul class="space-y-2 text-[11px] text-slate-400">
                        <li>• <strong class="text-white">Manutenção Centralizada:</strong> Altere o menu em um arquivo e mude em todo o sistema.</li>
                        <li>• <strong class="text-white">Organização:</strong> Evita arquivos <code class="text-red-400">.blade.php</code> com milhares de linhas.</li>
                        <li>• <strong class="text-white">Legibilidade:</strong> O código principal fica limpo e semântico.</li>
                    </ul>
                </div>
            </div>

            {{-- Exemplo Prático --}}
            <div class="bg-slate-800 p-6 rounded-xl border-r-4 border-red-600">
                <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Cenários Comuns</h2>

                <div class="space-y-4 font-mono">
                    <div class="p-3 bg-black/40 rounded border border-slate-700">
                        <p class="text-[10px] text-slate-500 mb-1">// Cabeçalho e Rodapé</p>
                        <code class="text-xs text-blue-300">&#64;include('app.layout.header')</code><br>
                        <code class="text-xs text-blue-300">&#64;include('app.layout.footer')</code>
                    </div>

                    <div class="p-3 bg-black/40 rounded border border-slate-700">
                        <p class="text-[10px] text-slate-500 mb-1">// Card de Fornecedor (dentro do loop)</p>
                        <p class="text-xs text-purple-400">&#64;foreach($fornecedores as $f)</p>
                        <p class="pl-4 text-xs text-blue-300">&#64;include('app.fornecedor.card', ['item' => $f])</p>
                        <p class="text-xs text-purple-400">&#64;endforeach</p>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-slate-900 rounded border border-slate-700">
                    <p class="text-[10px] text-slate-400 leading-relaxed italic">
                        <strong>Dica:</strong> Você pode passar dados extras para a subview usando um array como segundo parâmetro, como mostrado no exemplo do card acima.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 21">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a2 2 0 01-2 2H3a2 2 0 01-2-2V4a2 2 0 114 0v1a2 2 0 012 2h4a2 2 0 012-2V4z"></path><path d="M7 15v5m5-5v5m5-5v5M3 11h18"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Páginas como Quebra-Cabeças</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            {{-- Representação Visual Abstrata --}}
            <div class="relative h-80 bg-slate-900 rounded-2xl border-2 border-dashed border-slate-700 flex flex-col p-4 gap-2 overflow-hidden shadow-2xl">
                <div class="w-full h-12 bg-red-600/20 border-2 border-red-500 rounded-lg flex items-center justify-center animate-pulse">
                    <span class="text-[10px] font-mono text-red-400">@{{-- Header --}}</span>
                </div>

                <div class="flex flex-1 gap-2">
                    <div class="w-1/3 bg-blue-600/20 border-2 border-blue-500 rounded-lg flex items-center justify-center">
                         <span class="text-[10px] font-mono text-blue-400 rotate-90">@{{-- Sidebar --}}</span>
                    </div>
                    <div class="flex-1 bg-slate-800 border-2 border-slate-600 rounded-lg flex flex-col p-2 gap-2">
                        <div class="h-4 w-1/2 bg-slate-700 rounded"></div>
                        <div class="flex-1 border border-yellow-500/50 rounded border-dotted flex items-center justify-center">
                            <span class="text-[9px] text-yellow-500 uppercase font-bold tracking-widest">Conteúdo Dinâmico</span>
                        </div>
                    </div>
                </div>

                <div class="w-full h-8 bg-green-600/20 border-2 border-green-500 rounded-lg flex items-center justify-center">
                    <span class="text-[10px] font-mono text-green-400">@{{-- Footer --}}</span>
                </div>

                <div class="absolute top-20 right-4 text-[10px] text-slate-500 italic">
                    "Peças que se encaixam"
                </div>
            </div>

            {{-- Filosofia do Conceito --}}
            <div class="space-y-8">
                <div>
                    <h2 class="text-2xl font-bold text-white mb-2 italic">Modularidade & Reuso</h2>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        No desenvolvimento moderno, não criamos "páginas", criamos <span class="text-red-500 font-bold font-mono">Componentes</span>.
                        A diretiva <code class="text-white">&#64;include</code> é o adesivo que une essas peças.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-800 rounded-lg border border-slate-700">
                        <span class="block text-red-500 font-bold text-xl mb-1">01.</span>
                        <span class="text-[11px] text-white uppercase font-bold tracking-tighter">Isole a Lógica</span>
                        <p class="text-[10px] text-slate-500 mt-1">Cada arquivo cuida apenas de si mesmo.</p>
                    </div>
                    <div class="p-4 bg-slate-800 rounded-lg border border-slate-700">
                        <span class="block text-red-500 font-bold text-xl mb-1">02.</span>
                        <span class="text-[11px] text-white uppercase font-bold tracking-tighter">Replique sem Medo</span>
                        <p class="text-[10px] text-slate-500 mt-1">Use a mesma peça em 100 lugares diferentes.</p>
                    </div>
                </div>

                <blockquote class="border-l-4 border-red-600 pl-4 py-2">
    <p class="text-xs text-slate-300 italic">
        "Se você precisa alterar o mesmo texto em dois lugares, o seu código está te pedindo um <b>&#64;include</b>."
    </p>
</blockquote>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 22">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-6 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Arquitetura na Prática</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 italic">
            {{-- Arquivo 1: Layout Mestre --}}
            <div class="space-y-2">
                <h2 class="text-red-400 font-mono text-[10px] uppercase tracking-widest">// resources/views/layouts/app.blade.php</h2>
                <div class="bg-black p-4 rounded-lg border border-slate-700 font-mono text-[10px] leading-relaxed shadow-xl">
                    <p class="text-slate-500">&lt;body class="bg-gray-100"&gt;</p>
                    <p class="pl-4 text-blue-400 font-bold italic">&#64;include('layouts._partials.topo')</p>
                    <br>
                    <p class="pl-4 py-3 border-y border-red-900/50 bg-red-900/10 text-white italic">
                        <span class="text-red-500 block text-[9px] font-bold uppercase underline mb-1">// Espaço reservado:</span>
                        &#64;yield('conteudo_principal')
                    </p>
                    <br>
                    <p class="pl-4 text-blue-400 font-bold italic">&#64;include('layouts._partials.rodape')</p>
                    <p class="text-slate-500">&lt;/body&gt;</p>
                </div>
            </div>

            {{-- Arquivo 2: View de Conteúdo --}}
            <div class="space-y-2">
                <h2 class="text-red-400 font-mono text-[10px] uppercase tracking-widest">// resources/views/app/produtos.blade.php</h2>
                <div class="bg-slate-800 p-4 rounded-lg border border-slate-600 font-mono text-[10px] leading-relaxed shadow-xl">
                    <p class="text-purple-400 font-bold underline italic">&#64;extends('layouts.app')</p>
                    <br>
                    <p class="text-purple-400 italic">&#64;section('conteudo_principal')</p>
                    <div class="pl-4 border-l border-slate-600 my-1">
                        <p class="text-green-400">&lt;h1&gt;Lista de Produtos&lt;/h1&gt;</p>
                        <p class="text-slate-300">@@foreach($produtos as $p)</p>
                        <p class="pl-4 text-slate-300">@@include('app._components.card')</p>
                        <p class="text-slate-300">@@endforeach</p>
                    </div>
                    <p class="text-purple-400 italic">&#64;endsection</p>
                </div>

                <div class="bg-red-900/10 p-3 rounded border border-red-500/20 mt-4">
                    <p class="text-[9px] text-slate-300 leading-tight">
                        <span class="text-white font-bold uppercase">Como o Laravel processa:</span><br>
                        O Blade "carrega" o <span class="text-red-400">layouts.app</span>, insere o Topo e o Rodapé via <span class="text-red-400">include</span> e despeja o conteúdo da <span class="text-red-400">section</span> exatamente onde o <span class="text-red-400">yield</span> foi definido.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 23">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Herança de Templates</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Coluna 1: O Conceito --}}
            <div class="space-y-4">
                <h2 class="text-red-400 font-mono text-[10px] uppercase tracking-widest italic">// A Filosofia</h2>
                <div class="bg-slate-800 p-5 rounded-xl border border-slate-700 h-full">
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Em vez de repetir o <strong>Menu</strong> e o <strong>Rodapé</strong> em 50 arquivos, definimos um <span class="text-white font-bold">Layout Base</span>.
                    </p>
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center gap-2 text-[11px] text-slate-400">
                            <span class="text-red-500">✔</span> Redução de repetição (DRY)
                        </div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-400">
                            <span class="text-red-500">✔</span> Manutenção global instantânea
                        </div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-400">
                            <span class="text-red-500">✔</span> Código limpo e padronizado
                        </div>
                    </div>
                </div>
            </div>

            {{-- Coluna 2: As Diretivas --}}
            <div class="md:col-span-2 space-y-4">
                <h2 class="text-red-400 font-mono text-[10px] uppercase tracking-widest italic">// O Fluxo de Trabalho</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Passo 1 --}}
                    <div class="bg-black/50 p-4 rounded-lg border border-slate-700">
                        <span class="text-[9px] font-bold text-slate-500 uppercase">Passo 1: Definir o Layout Pai</span>
                        <div class="mt-2 font-mono text-[10px] text-blue-300">
                            &lt;html&gt;<br>
                            &nbsp;&nbsp;&lt;body&gt;<br>
                            &nbsp;&nbsp;&nbsp;&nbsp;&#64;include('topo')<br><br>
                            &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-yellow-400 font-bold underline italic">&#64;yield('conteudo')</span><br><br>
                            &nbsp;&nbsp;&nbsp;&nbsp;&#64;include('rodape')<br>
                            &nbsp;&nbsp;&lt;/body&gt;<br>
                            &lt;/html&gt;
                        </div>
                    </div>

                    {{-- Passo 2 --}}
                    <div class="bg-black/50 p-4 rounded-lg border border-slate-700">
                        <span class="text-[9px] font-bold text-slate-500 uppercase">Passo 2: Estender na View Filha</span>
                        <div class="mt-2 font-mono text-[10px] text-purple-400">
                            <span class="text-white underline italic">&#64;extends('layout.main')</span><br><br>
                            &#64;section('conteudo')<br>
                            &nbsp;&nbsp;<span class="text-green-400">&lt;h1&gt;Bem-vindo!&lt;/h1&gt;</span><br>
                            &nbsp;&nbsp;<span class="text-green-400">&lt;p&gt;Texto da Home...&lt;/p&gt;</span><br>
                            &#64;endsection
                        </div>
                    </div>
                </div>

                <div class="bg-red-900/10 p-4 rounded-xl border border-red-500/20 text-center">
                    <p class="text-xs text-slate-300 italic">
                        "O <b>&#64;yield</b> abre o espaço no pai, e a <b>&#64;section</b> entrega o conteúdo pelo filho."
                    </p>
                </div>
            </div>
        </div>


    </div>
</template>


<template x-if="slide === 24">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Componentes e Slots</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">
            {{-- Teoria e Sintaxe --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// O que são?</h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        São blocos reutilizáveis que funcionam como <strong>tags HTML customizadas</strong>. Ideais para elementos de UI consistentes.
                    </p>
                    <div class="mt-4 p-3 bg-black/50 rounded border border-slate-600 font-mono text-xs text-blue-300">
                        &lt;x-alerta tipo="sucesso"&gt;<br>
                        &nbsp;&nbsp;Dados salvos!<br>
                        &lt;/x-alerta&gt;
                    </div>
                </div>

                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Quando utilizar?</h2>
                    <div class="grid grid-cols-2 gap-2 text-[10px] text-slate-400 uppercase font-bold">
                        <div class="p-2 bg-black/30 rounded border border-slate-700 text-center">Botões</div>
                        <div class="p-2 bg-black/30 rounded border border-slate-700 text-center">Modais</div>
                        <div class="p-2 bg-black/30 rounded border border-slate-700 text-center">Inputs</div>
                        <div class="p-2 bg-black/30 rounded border border-slate-700 text-center">Cards</div>
                    </div>
                </div>
            </div>

            {{-- Exemplo Prático com Slot --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border-l-4 border-red-600 h-full">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// O conceito de Slots</h2>
                    <p class="text-[11px] text-slate-400 mb-4 italic underline decoration-red-900 underline-offset-4">Permitem injetar conteúdo em locais específicos do componente.</p>

                    <div class="bg-black p-4 rounded font-mono text-[10px] space-y-3 border border-slate-700">
                        <p class="text-slate-500">// Chamando o componente:</p>
                        <p class="text-yellow-400">&lt;x-card&gt;</p>
                        <p class="pl-4 text-purple-400">&#64;slot('titulo')</p>
                        <p class="pl-8 text-white">Fornecedor A</p>
                        <p class="pl-4 text-purple-400">&#64;endslot</p>
                        <p class="pl-4 text-slate-400 italic">Conteúdo principal do card...</p>
                        <p class="text-yellow-400">&lt;/x-card&gt;</p>
                    </div>

                    <div class="mt-6 p-4 bg-red-900/10 rounded border border-red-500/20">
                        <p class="text-[10px] text-slate-300">
                            <strong>Ganho:</strong> Forte modularidade e separação de responsabilidades. A lógica visual fica isolada do resto da página.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 25">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Organizando Scripts e Estilos</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">
            {{-- O Conceito de Stack --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// O que é o &#64;stack?</h2>
                    <p class="text-sm text-slate-300 leading-relaxed mb-4">
                        É um ponto de "depósito" no seu Layout principal. Você define onde os scripts extras devem ser renderizados.
                    </p>
                    <div class="bg-black p-3 rounded font-mono text-[11px] text-blue-300 border border-slate-600">
                        <span class="text-slate-500">// No layouts/app.blade.php</span><br>
                        &lt;head&gt; ... &lt;/head&gt;<br>
                        &lt;body&gt;<br>
                        &nbsp;&nbsp;&#64;yield('conteudo')<br><br>
                        &nbsp;&nbsp;<span class="text-yellow-400 font-bold">&#64;stack('scripts')</span><br>
                        &lt;/body&gt;
                    </div>
                </div>
            </div>

            {{-- O Conceito de Push --}}
            <div class="space-y-6">
                <div class="bg-slate-800 p-6 rounded-xl border-r-4 border-red-600">
                    <h2 class="text-red-400 font-mono text-xs mb-4 uppercase tracking-widest italic">// Empurrando conteúdo (&#64;push)</h2>
                    <p class="text-[11px] text-slate-400 mb-4">Em uma View específica, você "empurra" o código para a pilha:</p>

                    <div class="bg-black p-4 rounded font-mono text-[10px] space-y-2 border border-slate-700">
                        <p class="text-purple-400">&#64;push('scripts')</p>
                        <p class="pl-4 text-green-400">&lt;script src="meu-grafico.js"&gt;&lt;/script&gt;</p>
                        <p class="pl-4 text-green-400">&lt;script&gt; console.log('Iniciado!'); &lt;/script&gt;</p>
                        <p class="text-purple-400">&#64;endpush</p>
                    </div>

                    <div class="mt-6 flex gap-4">
                        <div class="flex-1 p-3 bg-slate-900 rounded border border-slate-700">
                            <p class="text-[9px] font-bold text-white uppercase mb-1">Stack vs Section</p>
                            <p class="text-[9px] text-slate-500">Sections sobrescrevem. Stacks <strong>acumulam</strong> (permite múltiplos pushes na mesma pilha).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 26">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 7m0 10V7m0 0l-6-3"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">O Caminho para o Sucesso</h1>
        </div>

        <div class="relative flex flex-col md:flex-row items-center justify-between gap-4 py-10">
            {{-- Passo 1: Rota --}}
            <div class="flex flex-col items-center group w-full">
                <div class="w-16 h-16 bg-slate-800 border-2 border-slate-600 rounded-full flex items-center justify-center mb-4 group-hover:border-red-500 transition-colors shadow-lg shadow-red-500/10">
                    <span class="text-white font-bold">01</span>
                </div>
                <h3 class="text-red-500 font-bold text-xs uppercase mb-2 italic">A Rota</h3>
                <p class="text-[10px] text-slate-400 text-center px-4 italic leading-relaxed">Definir o endpoint em <code class="text-white">web.php</code> que aponta para o Controller.</p>
            </div>

            <div class="hidden md:block text-slate-700 text-4xl animate-pulse">→</div>

            {{-- Passo 2: Controller --}}
            <div class="flex flex-col items-center group w-full">
                <div class="w-16 h-16 bg-slate-800 border-2 border-slate-600 rounded-full flex items-center justify-center mb-4 group-hover:border-red-500 transition-colors shadow-lg shadow-red-500/10">
                    <span class="text-white font-bold">02</span>
                </div>
                <h3 class="text-red-500 font-bold text-xs uppercase mb-2 italic">O Controller</h3>
                <p class="text-[10px] text-slate-400 text-center px-4 italic leading-relaxed">Preparar o array de <code class="text-white">$fornecedores</code> e retornar a view com <code class="text-white">compact()</code>.</p>
            </div>

            <div class="hidden md:block text-slate-700 text-4xl animate-pulse">→</div>

            {{-- Passo 3: Pastas --}}
            <div class="flex flex-col items-center group w-full">
                <div class="w-16 h-16 bg-slate-800 border-2 border-slate-600 rounded-full flex items-center justify-center mb-4 group-hover:border-red-500 transition-colors shadow-lg shadow-red-500/10">
                    <span class="text-white font-bold">03</span>
                </div>
                <h3 class="text-red-500 font-bold text-xs uppercase mb-2 italic">A Estrutura</h3>
                <p class="text-[10px] text-slate-400 text-center px-4 italic leading-relaxed">Garantir que as pastas <code class="text-white">layouts</code> e <code class="text-white">app/fornecedor</code> existam em <code class="text-white">views/</code>.</p>
            </div>

            <div class="hidden md:block text-slate-700 text-4xl animate-pulse">→</div>

            {{-- Passo 4: Atividade --}}
            <div class="flex flex-col items-center group w-full">
                <div class="w-16 h-16 bg-red-600 rounded-full flex items-center justify-center mb-4 shadow-lg shadow-red-600/50">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-white font-bold text-xs uppercase mb-2 italic tracking-widest">Pronto!</h3>
                <p class="text-[10px] text-red-400 font-bold text-center px-4 italic leading-relaxed underline">Agora inicie a codificação do Blade.</p>
            </div>
        </div>

        <div class="mt-12 bg-slate-900/50 p-6 rounded-2xl border border-slate-700 flex items-center gap-6">
            <div class="text-3xl">⚠️</div>
            <div class="text-[11px] text-slate-400 leading-relaxed italic">
                <strong>Atenção:</strong> Antes de iniciar, verifique se todos rodaram o comando <code class="text-white">php artisan serve</code> e se o arquivo <code class="text-white"></code>.
            </div>
        </div>
    </div>
</template>

<template x-if="slide === 27">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Mão na Massa: Desafio Blade</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 italic">

            {{-- Nível 1: Estrutura --}}
            <div class="bg-slate-800 p-5 rounded-xl border-t-4 border-slate-600 shadow-lg">
                <span class="text-red-500 font-bold text-xs uppercase">Nível 1: O Alicerce</span>
                <p class="text-[11px] text-slate-300 mt-3 leading-relaxed">
                    Crie um <strong>Layout Mestre</strong> em <code class="text-white">layouts/app.blade.php</code> com:
                </p>
                <ul class="text-[10px] text-slate-400 mt-2 space-y-1">
                    <li>• Um <code class="text-white">&#64;include</code> para o Topo.</li>
                    <li>• Um <code class="text-white">&#64;yield</code> para o conteúdo.</li>
                    <li>• Um <code class="text-white">&#64;stack</code> para scripts.</li>
                </ul>
            </div>

            {{-- Nível 2: Lógica --}}
            <div class="bg-slate-800 p-5 rounded-xl border-t-4 border-red-500 shadow-lg scale-105 z-10">
                <span class="text-red-500 font-bold text-xs uppercase">Nível 2: Dados Dinâmicos</span>
                <p class="text-[11px] text-slate-300 mt-3 leading-relaxed">
                    No seu <code class="text-white">FornecedorController</code>, envie um array de fornecedores. Na View:
                </p>
                <ul class="text-[10px] text-slate-400 mt-2 space-y-1">
                    <li>• Use <code class="text-white">&#64;extends</code> e <code class="text-white">&#64;section</code>.</li>
                    <li>• Use <code class="text-white">&#64;forelse</code> para listar os nomes.</li>
                    <li>• Exiba uma mensagem se a lista estiver vazia.</li>
                </ul>
            </div>

            {{-- Nível 3: Refatoração --}}
            <div class="bg-slate-800 p-5 rounded-xl border-t-4 border-yellow-500 shadow-lg">
                <span class="text-yellow-500 font-bold text-xs uppercase">Nível 3: Pro Player</span>
                <p class="text-[11px] text-slate-300 mt-3 leading-relaxed">
                    Refatore sua lista para torná-la profissional:
                </p>
                <ul class="text-[10px] text-slate-400 mt-2 space-y-1">
                    <li>• Crie um <strong>Componente</strong> para o Card do Fornecedor.</li>
                    <li>• Use <code class="text-white">$loop->iteration</code> para numerar os itens.</li>
                    <li>• Use <code class="text-white">&#64;push</code> para enviar um <code class="text-white">console.log</code> ao rodapé.</li>
                </ul>
            </div>
        </div>

        <div class="mt-8 p-4 bg-black/40 border border-dashed border-slate-600 rounded-lg">
            <h3 class="text-white text-[10px] font-bold uppercase mb-2">🚀 Objetivo Final:</h3>
            <p class="text-[11px] text-slate-400 leading-relaxed">
                Ao acessar <code class="text-red-400">/app/fornecedores</code>, o sistema deve renderizar uma página completa, modularizada, com tratamento de erro (lista vazia) e scripts organizados em pilhas.
            </p>
        </div>
    </div>
</template>

<template x-if="slide === 28">
    <div class="max-w-5xl w-full animate-fade-in text-slate-300">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Boas Práticas: O Padrão Laravel</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic">
            {{-- Coluna 1: O que FAZER --}}
            <div class="space-y-4">
                <h2 class="text-green-400 font-mono text-xs uppercase tracking-widest tracking-tighter">// ✅ O que seguir</h2>

                <div class="bg-slate-800 p-4 rounded-xl border-l-4 border-green-500 shadow-lg">
                    <h3 class="text-white text-xs font-bold mb-1">Mantenha as Views "Burras"</h3>
                    <p class="text-[10px] leading-relaxed">A View deve apenas exibir dados. Se você precisa fazer cálculos complexos ou consultas ao banco, faça no <strong>Controller</strong> ou no <strong>Model</strong>.</p>
                </div>

                <div class="bg-slate-800 p-4 rounded-xl border-l-4 border-green-500 shadow-lg">
                    <h3 class="text-white text-xs font-bold mb-1">Use a Notação de Ponto</h3>
                    <p class="text-[10px] leading-relaxed">Sempre use <code class="text-green-400">admin.perfil</code> em vez de barras. Isso mantém o padrão do ecossistema Laravel e evita erros de path.</p>
                </div>

                <div class="bg-slate-800 p-4 rounded-xl border-l-4 border-green-500 shadow-lg">
                    <h3 class="text-white text-xs font-bold mb-1">Componentize Elementos Repetitivos</h3>
                    <p class="text-[10px] leading-relaxed">Viu um código se repetindo? Transforme em um <code class="text-green-400">&#64;include</code> ou <code class="text-green-400">Componente</code> imediatamente.</p>
                </div>
            </div>

            {{-- Coluna 2: O que EVITAR --}}
            <div class="space-y-4">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest tracking-tighter">// ❌ O que evitar</h2>

                <div class="bg-slate-800 p-4 rounded-xl border-l-4 border-red-500 shadow-lg">
                    <h3 class="text-white text-xs font-bold mb-1">Evite blocos &#64;php extensos</h3>
                    <p class="text-[10px] leading-relaxed">Se o seu Blade tem mais lógica PHP do que tags HTML, sua arquitetura está errada. Refatore para o Controller.</p>
                </div>

                <div class="bg-slate-800 p-4 rounded-xl border-l-4 border-red-500 shadow-lg">
                    <h3 class="text-white text-xs font-bold mb-1">Cuidado com {!! '!!' !!}</h3>
                    <p class="text-[10px] leading-relaxed">Nunca exiba dados vindos diretamente do usuário sem escape. A segurança do seu app (XSS) depende disso.</p>
                </div>

                <div class="bg-slate-800 p-4 rounded-xl border-l-4 border-red-500 shadow-lg">
                    <h3 class="text-white text-xs font-bold mb-1">Não use Variáveis Globais</h3>
                    <p class="text-[10px] leading-relaxed">Evite usar <code class="text-red-400">$_GET</code> ou <code class="text-red-400">$_SESSION</code> direto na View. Passe tudo o que for necessário via Controller.</p>
                </div>
            </div>
        </div>

        <div class="mt-8 p-4 bg-blue-900/10 border border-blue-500/20 rounded-lg text-center">
            <p class="text-[11px] font-mono">
                <span class="text-blue-400 font-bold">Resumo de Ouro:</span> "Código Blade limpo é aquele que até um Designer consegue entender o fluxo sem saber PHP."
            </p>
        </div>
    </div>
</template>

<template x-if="slide === 29">
    <div class="max-w-5xl w-full animate-fade-in">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-700 pb-6 text-red-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h1 class="text-4xl font-bold text-white uppercase tracking-tighter italic">Espaço para Dúvidas</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            {{-- Checklist de Revisão --}}
            <div class="space-y-6">
                <h2 class="text-red-400 font-mono text-xs uppercase tracking-widest italic">// O que dominamos hoje:</h2>
                <ul class="space-y-3">
                    <li class="flex items-center gap-3 text-sm text-slate-300">
                        <span class="w-6 h-6 bg-green-900/30 text-green-500 rounded flex items-center justify-center text-[10px] font-bold">01</span>
                        Lógica de Views e Sintaxe Blade
                    </li>
                    <li class="flex items-center gap-3 text-sm text-slate-300">
                        <span class="w-6 h-6 bg-green-900/30 text-green-500 rounded flex items-center justify-center text-[10px] font-bold">02</span>
                        Diretivas Condicionais e de Repetição
                    </li>
                    <li class="flex items-center gap-3 text-sm text-slate-300">
                        <span class="w-6 h-6 bg-green-900/30 text-green-500 rounded flex items-center justify-center text-[10px] font-bold">03</span>
                        Herança, Layouts e Componentização
                    </li>
                    <li class="flex items-center gap-3 text-sm text-slate-300">
                        <span class="w-6 h-6 bg-green-900/30 text-green-500 rounded flex items-center justify-center text-[10px] font-bold">04</span>
                        Gestão de Assets com Stacks e Pushes
                    </li>
                </ul>
            </div>

            {{-- Call to Action --}}
            <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 text-center relative overflow-hidden shadow-2xl">
                <div class="absolute top-0 right-0 w-24 h-24 bg-red-600/10 rounded-full -mr-12 -mt-12"></div>

                <h3 class="text-white text-xl font-bold mb-4 italic italic">Pronto para o Próximo Nível?</h3>
                <p class="text-xs text-slate-400 mb-6 leading-relaxed italic">
                    Na próxima aula, vamos conectar nossas Views ao <strong>Banco de Dados</strong> usando o <strong>Eloquent ORM</strong>. Seus fornecedores deixarão de ser arrays estáticos e passarão a vir de tabelas reais!
                </p>

                <div class="p-4 bg-red-600 rounded-lg text-white font-bold uppercase tracking-widest animate-bounce cursor-pointer shadow-lg shadow-red-600/30">
                    Começar Atividade Prática
                </div>
            </div>
        </div>

        <div class="mt-12 text-center">
            <p class="text-[10px] text-slate-600 font-mono">Laravel 12.x • Curso de Desenvolvimento Web • Professor Renato</p>
        </div>
    </div>
</template>

<template x-if="slide === 30">
    <div class="max-w-5xl w-full animate-fade-in text-center">
        {{-- Ícone Central de Dúvidas --}}
        <div class="mb-8 inline-flex items-center justify-center w-24 h-24 rounded-full bg-red-600/10 border-2 border-red-600 shadow-lg shadow-red-600/20">
            <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
        </div>

        <h1 class="text-6xl font-black text-white uppercase tracking-tighter mb-4 italic">
            Dúvidas?
        </h1>

        <p class="text-slate-400 text-lg mb-12 max-w-2xl mx-auto italic">
            "O aprendizado é um processo iterativo. Não hesite em perguntar, pois cada dúvida sanada é um passo em direção à maestria no desenvolvimento."
        </p>

        <div class="inline-block bg-slate-800/50 p-8 rounded-3xl border border-slate-700 backdrop-blur-sm">
            <h2 class="text-red-500 font-mono text-sm uppercase tracking-widest mb-2 italic">Palestrante / Professor</h2>
            <p class="text-3xl font-bold text-white mb-4">Dr. Renato William Rodrigues de Souza</p>

            <div class="flex justify-center gap-6 mt-6">
                <span class="px-4 py-2 bg-slate-900 rounded-full border border-slate-700 text-[10px] text-slate-400 uppercase font-bold tracking-widest">
                    Laravel Specialist
                </span>
                <span class="px-4 py-2 bg-slate-900 rounded-full border border-slate-700 text-[10px] text-slate-400 uppercase font-bold tracking-widest">
                    Web Development
                </span>
            </div>
        </div>

        <div class="mt-16 text-slate-600 text-[10px] uppercase tracking-[0.3em] italic">
            Obrigado pela atenção • Laravel 12 Framework • 2026
        </div>
    </div>
</template>

    {{-- Navegação Inferior --}}
    <footer class="fixed bottom-0 left-0 w-full p-6 flex justify-between items-center bg-slate-900/90 backdrop-blur-sm border-t border-slate-800 z-40">
        <div class="flex items-center gap-6">
            <span class="hidden md:block text-[10px] font-mono text-slate-500 uppercase tracking-[0.4em]">Revision System // ADS</span>
            <div class="flex gap-2">
                <template x-for="i in totalSlides">
                    <div @click="slide = i" class="w-3 h-3 rounded-full cursor-pointer transition-all duration-300"
                         :class="slide === i ? 'bg-red-600 scale-125' : 'bg-slate-700 hover:bg-slate-500'"></div>
                </template>
            </div>
        </div>

        <div class="flex gap-4 font-mono">
            <button @click="if(slide > 1) slide--" class="px-4 py-1 bg-slate-800 hover:bg-slate-700 rounded text-xs uppercase font-bold transition-colors border border-slate-700" :disabled="slide === 1">Anterior</button>
            <button @click="if(slide < totalSlides) slide++" class="px-4 py-1 bg-red-600 hover:bg-red-500 rounded text-xs uppercase font-bold transition-colors shadow-lg shadow-red-900/20" :disabled="slide === totalSlides">Próximo</button>
        </div>
    </footer>

    <div class="fixed bottom-20 left-1/2 -translate-x-1/2 opacity-20 hover:opacity-100 transition-opacity pointer-events-none hidden md:block">
        <p class="text-[10px] font-mono uppercase tracking-widest text-slate-400 italic">Use as setas ← → do teclado</p>
    </div>

</body>
</html>
