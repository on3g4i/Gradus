@props(['usuario', 'tcc'])

<x-documentos.corpo titulo="Termo de Aceite do Orientador" :rota="route('documentos.termo', ['tcc' => $tcc])">

    Eu, Professor(a) <span class="h-5 m-1">{{$usuario->name}}</span>, do Curso de Ciência da
    Computação, do IFMG-Campus
    Formiga, aceito orientar o trabalho do(a) aluno(a) <span class="h-5 m-1">{{$tcc->aluno->name}} </span>. Declaro ter
    total
    conhecimento das normas de realização de trabalhos científicos, segundo o Regulamento de TCC vigente. Declaro
    ainda estar ciente do conteúdo do anteprojeto ora apresentado.
    <x-documentos.assinatura>
        Assinatura do Orientador(a)
    </x-documentos.assinatura>



</x-documentos.corpo>
